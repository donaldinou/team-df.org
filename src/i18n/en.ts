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
  notFound: {
    title: 'Page not found',
    text: 'This page does not exist or has been moved.',
    back: 'Back to the home page',
  },
};
