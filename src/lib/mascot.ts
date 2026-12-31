import postcss from 'postcss';

/** Options of `prepareMascotSvg`; every one is optional. */
export interface PrepareMascotOptions {
  /** Text of `<title>`; the French text of the source file when omitted. */
  title?: string | undefined;
  /** Text of `<desc>`; the French text of the source file when omitted. */
  desc?: string | undefined;
  /** Language of that text, written as `lang` on the root (BCP 47, e.g. `en`). */
  lang?: string | undefined;
  /** Class names added to the root element, after the `df-*` classes. */
  className?: string | undefined;
  /**
   * Keeps the `<style>` element. Only for renderers that need a self-contained
   * file (resvg has no page stylesheet): the HTML pages must never carry it.
   */
  keepStyle?: boolean | undefined;
}

const ROOT_TAG = /^<svg\b[^>]*>/;
const STYLE_ELEMENT = /<style\b[^>]*>[\s\S]*?<\/style>/g;
const LANG_TAG = /^[A-Za-z]{2,3}(-[A-Za-z0-9]{2,8})*$/;
const CLASS_LIST = /^[\w-]+( [\w-]+)*$/;

/** Escapes text for an XML element. */
function escapeText(text: string): string {
  return text
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;');
}

function attributeValue(tag: string, name: string): string | undefined {
  return new RegExp(`\\s${name}="([^"]*)"`).exec(tag)?.[1];
}

/** Replaces the text of the single `<title>` or `<desc>` element. */
function replaceText(svg: string, element: 'title' | 'desc', text: string) {
  const pattern = new RegExp(`(<${element}\\b[^>]*>)[^<]*(</${element}>)`, 'g');
  if ([...svg.matchAll(pattern)].length !== 1) {
    throw new Error(`Expected exactly one <${element}> element`);
  }
  const escaped = escapeText(text);
  return svg.replace(pattern, (_all, open: string, close: string) => {
    return `${open}${escaped}${close}`;
  });
}

/**
 * Makes one member illustration safe to inline in an HTML page, possibly many
 * times per page: it removes the `<style>` element (the rules live in
 * mascot.generated.css), removes every `df-*` id except the two that
 * `aria-labelledby` and `aria-describedby` point at (the same hooks stay as
 * classes), turns `xml:lang` into `lang`, and swaps in localized text.
 */
export function prepareMascotSvg(
  svg: string,
  options: PrepareMascotOptions = {},
): string {
  const root = ROOT_TAG.exec(svg)?.[0];
  if (root === undefined) throw new Error('Not an inline <svg> document');
  const { title, desc, lang, className, keepStyle = false } = options;
  if (lang !== undefined && !LANG_TAG.test(lang)) {
    throw new Error(`Invalid language tag "${lang}"`);
  }
  if (className !== undefined && !CLASS_LIST.test(className)) {
    throw new Error(`Invalid class list "${className}"`);
  }

  const referenced = new Set(
    ['aria-labelledby', 'aria-describedby'].flatMap(
      (name) => attributeValue(root, name)?.split(/\s+/) ?? [],
    ),
  );
  let result = svg.replace(/\sid="(df-[^"]*)"/g, (all, id: string) =>
    referenced.has(id) ? all : '',
  );
  if (!keepStyle) result = result.replace(STYLE_ELEMENT, '');
  if (title !== undefined) result = replaceText(result, 'title', title);
  if (desc !== undefined) result = replaceText(result, 'desc', desc);

  const finalLang = lang ?? attributeValue(root, 'xml:lang');
  return result.replace(ROOT_TAG, (tag) => {
    let next = tag.replace(/\sxml:lang="[^"]*"/, '');
    if (finalLang !== undefined) {
      next = next.replace('<svg', `<svg lang="${finalLang}"`);
    }
    if (className === undefined) return next;
    return /\sclass="/.test(next)
      ? next.replace(
          /\sclass="([^"]*)"/,
          (_all, classes: string) => ` class="${classes} ${className}"`,
        )
      : next.replace('<svg', `<svg class="${className}"`);
  });
}

type Declarations = Map<string, string>;
/** Rules by selector, in one cascade context (plain rules, or `@supports`). */
type RuleSet = Map<string, Declarations>;

const SUPPORTS_PARAMS = /^\(\s*--a\s*:\s*0\s*\)$/;
const MEMBER_PREFIX = '.df-duck.df-member-';

/** `#ffffff` to `#fff`, `a,b` to `a, b`: the style the linters expect. */
function normalizeValue(value: string): string {
  return value
    .replace(/#([0-9a-f])\1([0-9a-f])\2([0-9a-f])\3\b/gi, '#$1$2$3')
    .replace(/,(?=\S)/g, ', ');
}

/**
 * Adds the rules of one stylesheet to `set`, one entry per selector. Within one
 * stylesheet the last declaration of a property wins (the cascade of equal
 * specificity); between stylesheets two different values for the same selector
 * and property are a conflict, because the union could not honour both.
 */
function collect(set: RuleSet, rules: readonly postcss.Rule[]): void {
  const local: RuleSet = new Map();
  for (const rule of rules) {
    for (const selector of rule.selectors) {
      const declarations = local.get(selector) ?? new Map<string, string>();
      rule.walkDecls((declaration) => {
        declarations.set(declaration.prop, normalizeValue(declaration.value));
      });
      local.set(selector, declarations);
    }
  }
  for (const [selector, declarations] of local) {
    const known = set.get(selector) ?? new Map<string, string>();
    for (const [property, value] of declarations) {
      const previous = known.get(property);
      if (previous !== undefined && previous !== value) {
        throw new Error(
          `Conflicting ${property} for ${selector}: ${previous} and ${value}`,
        );
      }
      known.set(property, value);
    }
    set.set(selector, known);
  }
}

/** Plain rules and `@supports` rules of the `<style>` element of one SVG. */
function stylesOf(svg: string): {
  plain: postcss.Rule[];
  themed: postcss.Rule[];
} {
  const plain: postcss.Rule[] = [];
  const themed: postcss.Rule[] = [];
  for (const [, css] of svg.matchAll(/<style\b[^>]*>([\s\S]*?)<\/style>/g)) {
    for (const node of postcss.parse(css ?? '').nodes) {
      if (node.type === 'rule') {
        plain.push(node);
      } else if (
        node.type === 'atrule' &&
        node.name === 'supports' &&
        SUPPORTS_PARAMS.test(node.params)
      ) {
        node.walkRules((rule) => {
          themed.push(rule);
        });
      } else {
        throw new Error(
          `Unexpected CSS in an illustration: ${node.toString()}`,
        );
      }
    }
  }
  return { plain, themed };
}

/** Rules with the least specific selectors first, so no rule hides a later one. */
function render(set: RuleSet, indent: string): string {
  const selectors = [...set.keys()].sort(
    (a, b) =>
      Number(a.startsWith(MEMBER_PREFIX)) -
        Number(b.startsWith(MEMBER_PREFIX)) || a.localeCompare(b, 'en'),
  );
  return selectors
    .map((selector) => {
      const body = [...(set.get(selector) ?? [])]
        .map(([property, value]) => `${indent}  ${property}: ${value};`)
        .join('\n');
      return `${indent}${selector} {\n${body}\n${indent}}`;
    })
    .join('\n\n');
}

/**
 * Builds the stylesheet that replaces the `<style>` element of every member
 * illustration: the union of their rules, one rule per selector, the plain
 * rules first and then the same rules with `var(--df-*)` inside `@supports`.
 * The output is already formatted the way prettier and stylelint want it.
 */
export function extractMascotCss(svgs: readonly string[]): string {
  const plain: RuleSet = new Map();
  const themed: RuleSet = new Map();
  for (const svg of svgs) {
    const styles = stylesOf(svg);
    collect(plain, styles.plain);
    collect(themed, styles.themed);
  }
  const header = [
    '/*',
    ' * The rules of the style elements of the member illustrations, merged.',
    ' * Generated by `yarn mascot:css` from src/assets/mascot/members/*.svg: do',
    ' * not edit. The colour roles (--df-*) are set in mascot.css.',
    ' */',
  ].join('\n');
  const supports = `@supports (--a: 0) {\n${render(themed, '  ')}\n}`;
  return `${header}\n\n${render(plain, '')}\n\n${supports}\n`;
}
