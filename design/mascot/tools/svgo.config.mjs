// SVGO 3 config for the composed duck SVGs: default preset, keeping what CSS, themes and a11y rely on.
export default {
  multipass: true,
  plugins: [
    {
      name: "preset-default",
      params: {
        overrides: {
          removeViewBox: false, // the viewBox is the scaling contract
          cleanupIds: false, // ids are the stable hooks (df-eye-left, ...)
          inlineStyles: false, // would turn the class rules into style="" and defeat the var() override
          removeUnknownsAndDefaults: { keepRoleAttr: true }, // keep role="img"
          removeTitle: false, // member SVGs carry <title> (pseudo and rank) for accessibility
          removeDesc: false, // and <desc> (description of the costume)
        },
      },
    },
  ],
};
