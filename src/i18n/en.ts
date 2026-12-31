// PROVISIONAL: every string below is a placeholder until the content phase.
import type { Dictionary } from './fr.ts';

export const en: Dictionary = {
  site: {
    name: 'Team [*DF*]',
    description: 'Website of Team [*DF*], under construction.',
    // Decided by the owner (content brief). The Open Graph image repeats it.
    slogan:
      "The [*DF*] don't step on toes, they step on necks. (Tin din din !!!)",
    // DRAFT(T-11): alternative text of the Open Graph image, which shows the slogan.
    ogImageAlt:
      "The three founding ducks of Team [*DF*] and its slogan: The [*DF*] don't step on toes, they step on necks. (Tin din din !!!)",
  },
  nav: {
    label: 'Main navigation',
    home: 'Home',
    team: 'Team',
    history: 'History',
  },
  skipLink: 'Skip to content',
  language: {
    label: 'Language',
    fr: 'Français',
    en: 'English',
  },
  theme: {
    label: 'Theme',
    auto: 'Auto',
    light: 'Light',
    dark: 'Dark',
  },
  motion: {
    label: 'Animations',
    on: 'On',
    off: 'Off',
    stop: 'Stop animations',
  },
  footer: {
    line: '© {year} {name}',
  },
  home: {
    title: 'Home',
    underConstruction: 'Site under construction.',
  },
  // DRAFT(T-05), DRAFT(T-11): intro, category names, title and description.
  team: {
    title: 'The team',
    description:
      'All the ducks of Team [*DF*], sorted by category with their rank: the old-timers, the fugitives and the fans.',
    intro:
      'The [*DF*] are first and foremost a bunch of friends. Here are all the ducks of the team, sorted by category, each with their rank.',
    rankNote:
      'The ranks are deliberate puns in French, so they stay in French.',
    categories: {
      'vieilles-branches': 'The old-timers',
      fugitifs: 'The Fugitives',
      fans: 'The Fans',
    },
  },
  // DRAFT(T-07), DRAFT(T-11): origin of the name, title and description.
  history: {
    title: 'History',
    description:
      'The history of Team [*DF*]: where the name comes from, the LANs and the meetings, from 2002 to the pause of 2009.',
    originTitle: 'Where does the name come from?',
    origin: [
      'Team [*DF*] began as a bunch of geeks hooked on Counter-Strike 1.6 who decided to start a team. The name comes from the nickname of Flagada_Jones at a LAN: two friends, Donald_Duck and Gontran_Bonheur, modelled themselves on that universe.',
      'Other fraggers soon joined them, with a single condition: find a duck nickname.',
      'DF originally stood for "Disney Family". For obvious copyright reasons, the team was renamed "Duck Family" near the end of its life.',
    ],
    timelineTitle: 'Timeline',
    participants: 'Participants',
  },
  // DRAFT(T-09), DRAFT(T-10), DRAFT(T-11), DRAFT(C-13): the legal notice is a
  // draft, not legal advice. The owner has to have it reviewed before relying on it.
  legal: {
    title: 'Legal notice',
    description:
      'Legal notice of the Team [*DF*] website: publisher, host, contact, cookies and personal data, rights.',
    editorTitle: 'Publisher',
    editor: [
      'This is a personal, non-commercial website, published on a non-professional basis by Team [*DF*], a group of friends.',
      'The publisher is a private individual who has chosen to remain anonymous.',
    ],
    hostTitle: 'Host',
    host: 'The site is hosted by {name}, {address}.',
    hostPrivacy: 'Privacy policy of the host',
    contactTitle: 'Contact',
    contact:
      'For any question, write to the address below. It is written in a way that limits spam: replace "[{at}]" with @ and "[{dot}]" with a dot.',
    at: 'at',
    dot: 'dot',
    copy: 'Copy the address',
    copied: 'Address copied.',
    copyFailed: 'Copying failed: retype the address written above.',
    dataTitle: 'Cookies and personal data',
    data: [
      'This site uses no cookie, no audience measurement tool and no script or font from a third party, and it has no form.',
      'If you choose a theme (light or dark) or to stop the animations, that choice is kept in the local storage of your browser. It stays on your device and is never sent.',
      'Like any host, Cloudflare processes technical connection data (for example the IP address) to deliver and protect the site. Messages sent to the contact address are only used to reply.',
      'The link to the Discord server leads to a third-party service, which has its own terms.',
    ],
    trademarksTitle: 'Trademarks and independence',
    trademarks: [
      'This site is a project of friends. It has no link with Valve Corporation or The Walt Disney Company, and it is neither approved nor supported by them.',
      'Counter-Strike is a trademark of Valve Corporation. The nicknames of the members borrow names of characters from the Donald Duck universe, which belong to their rights holders. The ducks illustrated on this site are original creations that evoke those characters without reproducing them.',
    ],
    rightsTitle: 'Rights',
    rights: [
      'The source code of the site is released under the MIT license.',
      'The texts, the illustrations, the logo and the Team [*DF*] brand are not covered by that license: all rights reserved.',
    ],
    rightsSource: 'Source code on GitHub',
  },
  notFound: {
    title: 'Page not found',
    text: 'This page does not exist or has been moved.',
    back: 'Back to the home page',
  },
};
