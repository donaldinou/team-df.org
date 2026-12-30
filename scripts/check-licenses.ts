// Checks the license of every installed package against config/licenses.json.
// The scan is done by license-checker-rseidelsohn and the SPDX expressions (OR / AND)
// are evaluated by spdx-satisfies: nothing is parsed by hand here.
// Run: node scripts/check-licenses.ts
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { init } from 'license-checker-rseidelsohn';
import type { ModuleInfos } from 'license-checker-rseidelsohn';
import satisfies from 'spdx-satisfies';

export interface LicenseException {
  /** Exact package name, or a prefix that ends with `*`. */
  package: string;
  /** The exact license the exception was written for. */
  licenses: string;
  reason: string;
}

export interface LicensePolicy {
  allowed: string[];
  exceptions: LicenseException[];
}

export interface Evaluation {
  /** Violations, one sentence each, `name@version: why`. */
  violations: string[];
  /** Packages accepted through an exception, with the written reason. */
  excepted: { name: string; licenses: string; reason: string }[];
  /** Exceptions that matched no installed package (stale or platform specific). */
  unusedExceptions: string[];
  /** Number of packages looked at. */
  total: number;
}

function matchesPackage(pattern: string, name: string): boolean {
  return pattern.endsWith('*')
    ? name.startsWith(pattern.slice(0, -1))
    : pattern === name;
}

/** `name@1.2.3` -> `name` (scoped names start with an @). */
export function packageName(id: string): string {
  const at = id.lastIndexOf('@');
  return at > 0 ? id.slice(0, at) : id;
}

/** The license text of a package as one SPDX expression; several licenses must all be allowed. */
export function licenseExpression(
  licenses: string | readonly string[] | undefined,
): string | undefined {
  if (licenses === undefined) return undefined;
  if (typeof licenses === 'string') return licenses;
  return licenses.length === 0
    ? undefined
    : licenses.map((license) => `(${license})`).join(' AND ');
}

/** Applies the policy to the packages license-checker found. */
export function evaluateLicenses(
  packages: ModuleInfos,
  policy: LicensePolicy,
): Evaluation {
  const violations: string[] = [];
  const excepted: Evaluation['excepted'] = [];
  const used = new Set<LicenseException>();
  for (const [id, info] of Object.entries(packages)) {
    const name = packageName(id);
    const expression = licenseExpression(info.licenses);
    const exception = policy.exceptions.find((candidate) =>
      matchesPackage(candidate.package, name),
    );
    if (exception !== undefined) {
      used.add(exception);
      if (expression === exception.licenses) {
        excepted.push({
          name: id,
          licenses: expression,
          reason: exception.reason,
        });
      } else {
        violations.push(
          `${id}: the license is ${expression ?? 'unknown'} but its exception in config/licenses.json was written for ${exception.licenses}; review it`,
        );
      }
      continue;
    }
    if (
      expression === undefined ||
      /UNKNOWN|UNLICENSED|SEE LICENSE|Custom:|\*/i.test(expression)
    ) {
      violations.push(
        `${id}: license is missing, unknown or only guessed (${expression ?? 'none'})`,
      );
      continue;
    }
    let allowed: boolean;
    try {
      allowed = satisfies(expression, policy.allowed);
    } catch {
      violations.push(`${id}: "${expression}" is not a valid SPDX expression`);
      continue;
    }
    if (!allowed) {
      violations.push(
        `${id}: ${expression} is not in the allowlist and has no exception in config/licenses.json`,
      );
    }
  }
  return {
    violations,
    excepted,
    unusedExceptions: policy.exceptions
      .filter((exception) => !used.has(exception))
      .map((exception) => exception.package),
    total: Object.keys(packages).length,
  };
}

/** Reads and checks the shape of config/licenses.json. */
export function parsePolicy(json: string): LicensePolicy {
  const parsed = JSON.parse(json) as Partial<LicensePolicy>;
  const { allowed, exceptions } = parsed;
  if (!Array.isArray(allowed) || !Array.isArray(exceptions)) {
    throw new Error(
      'config/licenses.json needs "allowed" and "exceptions" arrays',
    );
  }
  for (const exception of exceptions) {
    if (
      typeof exception.package !== 'string' ||
      typeof exception.licenses !== 'string' ||
      typeof exception.reason !== 'string' ||
      exception.reason.trim().length < 20
    ) {
      throw new Error(
        'every exception in config/licenses.json needs package, licenses and a written reason',
      );
    }
  }
  return { allowed, exceptions };
}

function scan(root: string): Promise<ModuleInfos> {
  return new Promise((resolve, reject) => {
    init({ start: root, excludePrivatePackages: true }, (error, packages) => {
      if (error) reject(error);
      else resolve(packages);
    });
  });
}

/** CLI body: prints the result and returns the process exit code. */
export async function main(root = '.'): Promise<number> {
  const policy = parsePolicy(
    readFileSync(join(root, 'config', 'licenses.json'), 'utf8'),
  );
  const result = evaluateLicenses(await scan(root), policy);
  for (const { name, licenses, reason } of result.excepted) {
    console.log(`exception: ${name} (${licenses}): ${reason}`);
  }
  for (const pattern of result.unusedExceptions) {
    console.warn(
      `warning: the exception for ${pattern} matched no installed package`,
    );
  }
  if (result.violations.length > 0) {
    console.error(
      result.violations.map((violation) => `- ${violation}`).join('\n'),
    );
    console.error(
      `check-licenses: ${String(result.violations.length)} problem(s)`,
    );
    return 1;
  }
  console.log(
    `check-licenses: ${String(result.total)} packages, ${String(result.excepted.length)} through documented exceptions, all licenses allowed`,
  );
  return 0;
}

if (import.meta.main) process.exitCode = await main();
