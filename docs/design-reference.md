# Design Reference

The `/design` page documents the shared foundations and components for ESGCP Malaysia.

| What | Where |
| --- | --- |
| Sections and display order | `includes/design-sections.php` |
| Component demos | `views/components/design/sections/` |
| Component templates | `views/components/` |
| Tokens, typography, and layout helpers | `assets/css/foundations.css` |
| Component styles | `assets/css/components/` |

Read the relevant demo before adding a component to a page. Use `component()` with its documented props and variants.
Read [Class Conventions](conventions-classes.md) and [SVG Icons](conventions-icons.md) for markup and icon usage.

When updating a component API, update its call sites and demo. Add a registry entry for each new demo with its label,
section ID, and file name. The section ID must match the registry target and the demo heading referenced by
`aria-labelledby`.
