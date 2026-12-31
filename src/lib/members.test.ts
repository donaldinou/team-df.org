import { describe, expect, it } from 'vitest';
import {
  CATEGORIES,
  groupMembers,
  memberAnchor,
  resolveMemberName,
  resolveParticipants,
} from './members.ts';

const donald = {
  id: 'donald-duck',
  pseudo: 'Donald_Duck',
  aliases: ['Do', 'Donald'],
  category: 'vieilles-branches',
  order: 1,
};
const kiwi = {
  id: 'kiwi',
  pseudo: 'Kiwi',
  aliases: [],
  category: 'fans',
  order: 3,
};
const geo = {
  id: 'geo-trouvetou',
  pseudo: 'Geo_Trouvetou',
  aliases: ['Geo'],
  category: 'fugitifs',
  order: 2,
};
const members = [kiwi, geo, donald];

describe('groupMembers', () => {
  it('follows the order of the categories, not the order of the input', () => {
    expect(groupMembers(members).map((group) => group.category)).toEqual([
      ...CATEGORIES,
    ]);
    expect(groupMembers(members).map((group) => group.members)).toEqual([
      [donald],
      [geo],
      [kiwi],
    ]);
  });

  it('sorts each group by order', () => {
    const second = { ...donald, id: 'flagada-jones', order: 4 };
    const first = { ...donald, id: 'popop-duck', order: 3 };
    const [group] = groupMembers([second, first, donald]);
    expect(group?.members.map((member) => member.order)).toEqual([1, 3, 4]);
  });

  it('keeps a category without a member as an empty group', () => {
    expect(groupMembers([donald]).map((group) => group.members.length)).toEqual(
      [1, 0, 0],
    );
  });

  it('does not change the input', () => {
    const input = [kiwi, donald];
    groupMembers(input);
    expect(input).toEqual([kiwi, donald]);
  });

  it('rejects a member of an unknown category', () => {
    expect(() => groupMembers([{ ...donald, category: 'fanz' }])).toThrow(
      'Unknown member category "fanz"',
    );
  });
});

describe('memberAnchor', () => {
  it('is the fragment of the member id', () => {
    expect(memberAnchor('donald-duck')).toBe('#donald-duck');
  });
});

describe('resolveMemberName', () => {
  it.each([
    ['the pseudo', 'Donald_Duck'],
    ['the pseudo in other letters', 'dONALD_dUCK'],
    ['the id', 'donald-duck'],
    ['an alias', 'Do'],
    ['an alias in lower case', 'donald'],
    ['a padded name', '  Donald  '],
  ])('finds a member by %s', (_label, name) => {
    expect(resolveMemberName(members, name)).toBe(donald);
  });

  it('returns undefined for a stranger', () => {
    expect(resolveMemberName(members, 'Zorro')).toBeUndefined();
    const nobody: (typeof donald)[] = [];
    expect(resolveMemberName(nobody, 'Do')).toBeUndefined();
  });
});

describe('resolveParticipants', () => {
  it('maps names to members in order', () => {
    expect(resolveParticipants(members, ['Geo', 'Do', 'Kiwi'])).toEqual([
      geo,
      donald,
      kiwi,
    ]);
  });

  it('merges two names of the same member', () => {
    expect(
      resolveParticipants(members, ['Do', 'Donald', 'Donald_Duck']),
    ).toEqual([donald]);
  });

  it('accepts an empty list', () => {
    expect(resolveParticipants(members, [])).toEqual([]);
  });

  it('throws on an unknown name', () => {
    expect(() => resolveParticipants(members, ['Do', 'Zorro'])).toThrow(
      'Unknown participant "Zorro"',
    );
  });
});
