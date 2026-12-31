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
    placeholderOne: 'Page coming soon',
    placeholderTwo: 'Another page coming soon',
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
  notFound: {
    title: 'Page not found',
    text: 'This page does not exist or has been moved.',
    back: 'Back to the home page',
  },
};
