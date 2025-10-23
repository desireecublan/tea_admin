# Color Palette Update Plan

## Information Gathered
- The website uses SCSS for styling, with variables defined in `public/source/scss/_variables.scss` (Bootstrap defaults) and `public/source/scss/_custom-variables.scss` (custom overrides).
- Current primary color is #287F71 (green), secondary is #963b68 (purple).
- Custom variables include sidebar and topbar colors.
- Build process uses Gulp to compile SCSS to CSS in `public/css/`.

## Plan
- Update `public/source/scss/_variables.scss`:
  - Change `$primary` from `$green` (#287F71) to #9CAB90.
  - Change `$secondary` from `$purple` (#963b68) to #4A4A4A.
  - Optionally map additional colors: #F2F2F2 to a light background, #6E8575 to a success variant, #000000 to black, #E3D9C9 to a neutral.
- Update `public/source/scss/_custom-variables.scss`:
  - Change sidebar hover and active colors to use #9CAB90.
  - Adjust related backgrounds (e.g., sidebar-item-active-bg to a tinted version of #9CAB90).
- Run `gulp build` to compile updated SCSS to CSS.

## Dependent Files to be Edited
- `public/source/scss/_variables.scss`
- `public/source/scss/_custom-variables.scss`

## Followup Steps
- Execute `gulp build` to generate new CSS files.
- Test the website to ensure colors render correctly.
