/** Categories of the Team page, in display order (the order of the content brief). */
export const CATEGORIES = ['vieilles-branches', 'fugitifs', 'fans'] as const;
type CategoryId = (typeof CATEGORIES)[number];

/** What the helpers need to know about a member. */
export interface NamedMember {
  /** Slug of the pseudo: file name of the entry, anchor of the card, name of the illustration. */
  id: string;
  pseudo: string;
  aliases: readonly string[];
}

export interface CategoryGroup<T> {
  category: CategoryId;
  members: T[];
}

/**
 * Members grouped by category, in the order of `CATEGORIES`, each group sorted
 * by `order`. A category without a member stays in the result (an empty
 * group); a member of an unknown category throws, so a typo fails the build.
 */
export function groupMembers<T extends { category: string; order: number }>(
  members: readonly T[],
): CategoryGroup<T>[] {
  for (const member of members) {
    if (!(CATEGORIES as readonly string[]).includes(member.category)) {
      throw new Error(`Unknown member category "${member.category}"`);
    }
  }
  return CATEGORIES.map((category) => ({
    category,
    members: members
      .filter((member) => member.category === category)
      .sort((a, b) => a.order - b.order),
  }));
}

/** Fragment that points at the card of a member on the Team page. */
export function memberAnchor(id: string): string {
  return `#${id}`;
}

function key(name: string): string {
  return name.trim().toLowerCase();
}

/**
 * The member a name stands for, whatever the case: the pseudo, the id or one
 * of the aliases. `undefined` when no member answers to that name.
 */
export function resolveMemberName<T extends NamedMember>(
  members: readonly T[],
  name: string,
): T | undefined {
  const wanted = key(name);
  return members.find((member) =>
    [member.pseudo, member.id, ...member.aliases].some(
      (candidate) => key(candidate) === wanted,
    ),
  );
}

/**
 * The members behind a list of names, in the order of the list and without
 * duplicates (`Do` and `Donald` are one member). An unknown name throws: a
 * timeline entry must never point at nobody.
 */
export function resolveParticipants<T extends NamedMember>(
  members: readonly T[],
  names: readonly string[],
): T[] {
  const resolved: T[] = [];
  for (const name of names) {
    const member = resolveMemberName(members, name);
    if (member === undefined) {
      throw new Error(`Unknown participant "${name}"`);
    }
    if (!resolved.includes(member)) resolved.push(member);
  }
  return resolved;
}
