// PROVISIONAL: every string below is a placeholder until the content phase.
// French is the source of truth: the `Dictionary` type is derived from it and
// `en.ts` must satisfy that type (a missing or extra key is a compile error).
// `{name}` style placeholders are filled in by `interpolate()`.
export const fr = {
  site: {
    name: 'Team [*DF*]',
    description: 'Site de la team [*DF*], en construction.',
    // Verbatim from the owner (content brief). The Open Graph image repeats it.
    slogan:
      "Les [*DF*] mettent les pieds où ils veulent... Et c'est souvent dans la gueule! (Tin din din !!!)",
    // DRAFT(T-11): alternative text of the Open Graph image, which shows the slogan.
    ogImageAlt:
      "Les trois canards fondateurs de la Team [*DF*] et son slogan : Les [*DF*] mettent les pieds où ils veulent... Et c'est souvent dans la gueule! (Tin din din !!!)",
  },
  nav: {
    label: 'Navigation principale',
    home: 'Accueil',
    placeholderOne: 'Page à venir',
    placeholderTwo: 'Autre page à venir',
  },
  skipLink: 'Aller au contenu',
  language: {
    label: 'Langue',
    fr: 'Français',
    en: 'English',
  },
  theme: {
    label: 'Thème',
    auto: 'Auto',
    light: 'Clair',
    dark: 'Sombre',
  },
  motion: {
    label: 'Animations',
    on: 'Activées',
    off: 'Désactivées',
    stop: 'Arrêter les animations',
  },
  footer: {
    line: '© {year} {name}',
  },
  home: {
    title: 'Accueil',
    underConstruction: 'Site en construction.',
  },
  notFound: {
    title: 'Page introuvable',
    text: 'Cette page n’existe pas ou a été déplacée.',
    back: 'Retour à l’accueil',
  },
};

export type Dictionary = typeof fr;
