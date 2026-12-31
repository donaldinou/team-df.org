// French is the source of truth: the `Dictionary` type is derived from it and
// `en.ts` must satisfy that type (a missing or extra key is a compile error).
// `{name}` style placeholders are filled in by `interpolate()`.
// Texts marked DRAFT(<id>) are drafts that await the owner's validation.
export const fr = {
  site: {
    name: 'Team [*DF*]',
    // DRAFT(T-11): description of the site, used by the home page and llms.txt.
    description:
      'Site de la team [*DF*] (Duck Family), une bande de copains accros à Counter-Strike 1.6 : les membres, les phrases cultes, les stats et l’histoire de la team.',
    // Verbatim from the owner (content brief). The Open Graph image repeats it.
    slogan:
      "Les [*DF*] mettent les pieds où ils veulent... Et c'est souvent dans la gueule! (Tin din din !!!)",
    // DRAFT(T-11): alternative text of the Open Graph image, which shows the slogan.
    ogImageAlt:
      "Les trois canards fondateurs de la Team [*DF*] et son slogan : Les [*DF*] mettent les pieds où ils veulent... Et c'est souvent dans la gueule! (Tin din din !!!)",
  },
  // DRAFT(T-12): navigation labels (the footer link reuses `legal.title`).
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
    line: '© {year}',
  },
  // DRAFT(T-01), DRAFT(T-02), DRAFT(T-03), DRAFT(T-04), DRAFT(T-11), DRAFT(T-13):
  // presentation, labels, quote block, stats block, accessible names.
  home: {
    title: 'Accueil',
    // Decided by the owner: the title of the home page in both languages.
    documentTitle: 'Team [*DF*] - Duck Family',
    teamCta: 'Rencontrer la team',
    historyCta: 'Lire l’histoire',
    aboutTitle: 'Qui sont les [*DF*] ?',
    about: [
      'La team [*DF*], c’est une bande de geeks accros à Counter-Strike 1.6 qui ont monté une team, avec une seule règle pour y entrer : trouver un blaze de canard.',
      'Après des LAN, des matches et beaucoup de frags, la team est en pause depuis 2009. Elle reste, et restera, un groupe d’amis.',
    ],
    discordText: 'Le serveur Discord sert surtout aux retrouvailles.',
    discordLink: 'Rejoindre le Discord',
    quotes: {
      title: 'Phrases cultes',
      latest: 'Dernière phrase culte',
      slide: '{n} sur {total}',
      previous: 'Citation précédente',
      next: 'Citation suivante',
      goTo: 'Aller à la citation {n}',
      pause: 'Mettre en pause le défilement automatique',
      play: 'Relancer le défilement automatique',
    },
    stats: {
      title: 'Dernières stats',
      asOf: 'Stats arrêtées le {date}.',
      matches: 'matches',
      wins: 'victoires',
      losses: 'défaites',
      draws: 'nuls',
      winRate: 'de victoires',
      summary:
        '{matches} matches : {wins} victoires, {losses} défaites et {draws} nuls, soit {rate} de victoires. Stats arrêtées le {date}.',
    },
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
  // DRAFT(T-09), DRAFT(T-10), DRAFT(T-11), DRAFT(C-13): the legal notice is a
  // draft, not legal advice. The owner has to have it reviewed before relying on it.
  legal: {
    title: 'Mentions légales',
    description:
      'Mentions légales du site de la team [*DF*] : éditeur, hébergeur, contact, cookies et données personnelles, droits.',
    editorTitle: 'Éditeur',
    editor: [
      'Ce site est un site personnel, sans but commercial, édité à titre non professionnel par la team [*DF*], un groupe d’amis.',
      'L’éditeur est une personne physique qui a choisi de rester anonyme.',
    ],
    hostTitle: 'Hébergeur',
    host: 'Le site est hébergé par {name}, {address}.',
    hostPrivacy: 'Politique de confidentialité de l’hébergeur',
    contactTitle: 'Contact',
    contact:
      'Pour toute question, écrivez à l’adresse ci-dessous. Elle est écrite de façon à limiter le spam : remplacez « [{at}] » par @ et « [{dot}] » par un point.',
    at: 'arobase',
    dot: 'point',
    copy: 'Copier l’adresse',
    copied: 'Adresse copiée.',
    copyFailed: 'La copie a échoué : recopiez l’adresse écrite ci-dessus.',
    dataTitle: 'Cookies et données personnelles',
    data: [
      'Ce site n’utilise ni cookie, ni outil de mesure d’audience, ni script ou police venant d’un tiers, et il n’a aucun formulaire.',
      'Si vous choisissez un thème (clair ou sombre) ou l’arrêt des animations, ce choix est gardé dans le stockage local de votre navigateur. Il reste sur votre appareil et n’est jamais envoyé.',
      'Comme tout hébergeur, Cloudflare traite des données techniques de connexion (par exemple l’adresse IP) pour délivrer le site et le protéger. Les messages envoyés à l’adresse de contact ne servent qu’à répondre.',
      'Le lien vers le serveur Discord mène à un service tiers, qui a ses propres conditions.',
    ],
    trademarksTitle: 'Marques et indépendance',
    trademarks: [
      'Ce site est un projet d’amis. Il n’a aucun lien avec Valve Corporation ni avec The Walt Disney Company, et il n’est ni approuvé ni soutenu par elles.',
      'Counter-Strike est une marque de Valve Corporation. Les pseudos des membres reprennent des noms de personnages de l’univers de Donald Duck, qui appartiennent à leurs ayants droit. Les canards illustrés sur ce site sont des créations originales qui évoquent ces personnages sans les reproduire.',
    ],
    rightsTitle: 'Droits',
    rights: [
      'Le code source du site est publié sous licence MIT.',
      'Les textes, les illustrations, le logo et la marque Team [*DF*] ne sont pas couverts par cette licence : tous droits réservés.',
    ],
    rightsSource: 'Code source sur GitHub',
  },
  notFound: {
    title: 'Page introuvable',
    text: 'Cette page n’existe pas ou a été déplacée.',
    back: 'Retour à l’accueil',
  },
};

export type Dictionary = typeof fr;
