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
    team: 'Team',
    history: 'Histoire',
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
  // DRAFT(T-05), DRAFT(T-11): intro, English category names, title and description.
  team: {
    title: 'La team',
    description:
      'Tous les canards de la team [*DF*], rangés par catégorie avec leur rang : les vieilles branches, les fugitifs et les fans.',
    intro:
      'Les [*DF*], c’est avant tout une bande de copains. Voici tous les canards de la team, rangés par catégorie, chacun avec son rang.',
    rankNote: 'Les rangs sont des jeux de mots voulus.',
    categories: {
      'vieilles-branches': 'Les vieilles branches',
      fugitifs: 'Les Fugitifs',
      fans: 'Les Fans',
    },
  },
  // DRAFT(T-07), DRAFT(T-11): origin of the name, title and description.
  history: {
    title: 'Histoire',
    description:
      'L’histoire de la team [*DF*] : l’origine du nom, les LAN et les rencontres, de 2002 à la pause de 2009.',
    originTitle: 'D’où vient le nom ?',
    origin: [
      'La team [*DF*], c’est d’abord une bande de geeks accros à Counter-Strike 1.6 qui ont décidé de monter une team. Le nom vient du pseudo de Flagada_Jones, lors d’une LAN : deux amis, Donald_Duck et Gontran_Bonheur, se sont calqués sur cet univers.',
      'D’autres fraggeurs les ont bientôt rejoints, avec une seule condition : trouver un blaze de canard.',
      'À l’origine, DF voulait dire « Disney Family ». Pour des raisons évidentes de copyright, la team a été rebaptisée « Duck Family » vers la fin de sa vie.',
    ],
    timelineTitle: 'Frise chronologique',
    participants: 'Participants',
  },
  notFound: {
    title: 'Page introuvable',
    text: 'Cette page n’existe pas ou a été déplacée.',
    back: 'Retour à l’accueil',
  },
};

export type Dictionary = typeof fr;
