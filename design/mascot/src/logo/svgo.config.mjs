// SVGO 3 config for the logo: default preset, keeping what the CSS and a11y hooks depend on.
export default {
  multipass: true,
  plugins: [
    {
      name: "preset-default",
      params: {
        overrides: {
          removeViewBox: false, // the viewBox is the scaling contract
          cleanupIds: false, // no ids are used; class names are the stable hooks
          removeUnknownsAndDefaults: { keepRoleAttr: true }, // keep role="img" for inline use
        },
      },
    },
  ],
};
