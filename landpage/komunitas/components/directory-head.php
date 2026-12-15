<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= htmlspecialchars($directoryPageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols Outlined -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Tailwind CSS v3 -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary-fixed": "#002113",
                        "on-tertiary-container": "#f5fff6",
                        "outline-variant": "#bccac0",
                        "primary-fixed-dim": "#68dba9",
                        "on-secondary": "#ffffff",
                        "on-background": "#131b2e",
                        "surface-dim": "#d2d9f4",
                        "tertiary-fixed": "#6ffbbe",
                        "surface-bright": "#faf8ff",
                        "outline": "#6d7a72",
                        "on-error": "#ffffff",
                        "on-surface": "#131b2e",
                        "on-secondary-container": "#306d58",
                        "on-primary-container": "#f5fff7",
                        "on-primary": "#ffffff",
                        "inverse-surface": "#283044",
                        "surface-container": "#eaedff",
                        "secondary": "#2b6954",
                        "on-tertiary": "#ffffff",
                        "background": "#faf8ff",
                        "primary-fixed": "#85f8c4",
                        "primary": "#006948",
                        "tertiary-container": "#00855b",
                        "error": "#ba1a1a",
                        "on-surface-variant": "#3d4a42",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#002114",
                        "tertiary": "#006947",
                        "surface-container-high": "#e2e7ff",
                        "secondary-fixed-dim": "#95d3ba",
                        "on-error-container": "#93000a",
                        "surface-tint": "#006c4a",
                        "primary-container": "#00855d",
                        "surface-variant": "#dae2fd",
                        "on-secondary-fixed-variant": "#0b513d",
                        "secondary-fixed": "#b0f0d6",
                        "surface": "#faf8ff",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#005236",
                        "surface-container-low": "#f2f3ff",
                        "on-secondary-fixed": "#002117",
                        "inverse-on-surface": "#eef0ff",
                        "surface-container-highest": "#dae2fd",
                        "secondary-container": "#adedd3",
                        "tertiary-fixed-dim": "#4edea3",
                        "on-primary-fixed-variant": "#005137",
                        "inverse-primary": "#68dba9"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "space-xs": "0.25rem",
                        "gutter-mobile": "1rem",
                        "space-lg": "1.5rem",
                        "margin-desktop": "3rem",
                        "margin-mobile": "1rem",
                        "space-xl": "2.5rem",
                        "space-md": "1rem",
                        "gutter": "1.5rem",
                        "space-sm": "0.5rem",
                        "margin": "2rem"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "display-hero": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "display-hero-mobile": ["Inter"],
                        "label-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["1.25rem", {
                            "lineHeight": "1.75rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["2.25rem", {
                            "lineHeight": "2.75rem",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["1.5rem", {
                            "lineHeight": "2rem",
                            "letterSpacing": "-0.015em",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["0.875rem", {
                            "lineHeight": "1.25rem",
                            "letterSpacing": "0",
                            "fontWeight": "400"
                        }],
                        "label-md": ["0.75rem", {
                            "lineHeight": "1rem",
                            "letterSpacing": "0.02em",
                            "fontWeight": "600"
                        }],
                        "display-hero": ["3.5rem", {
                            "lineHeight": "4rem",
                            "letterSpacing": "-0.03em",
                            "fontWeight": "800"
                        }],
                        "body-lg": ["1.125rem", {
                            "lineHeight": "1.75rem",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["0.6875rem", {
                            "lineHeight": "0.875rem",
                            "letterSpacing": "0.04em",
                            "fontWeight": "700"
                        }],
                        "display-hero-mobile": ["2.25rem", {
                            "lineHeight": "2.75rem",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "800"
                        }],
                        "label-lg": ["0.875rem", {
                            "lineHeight": "1.25rem",
                            "letterSpacing": "0.01em",
                            "fontWeight": "600"
                        }],
                        "body-md": ["1rem", {
                            "lineHeight": "1.5rem",
                            "letterSpacing": "0",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["1.75rem", {
                            "lineHeight": "2.25rem",
                            "letterSpacing": "-0.015em",
                            "fontWeight": "700"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
            line-height: 1;
        }

        .custom-shadow-card {
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 4px 16px -2px rgba(6, 78, 59, 0.05);
        }

        .custom-shadow-hover:hover {
            box-shadow: 0 10px 25px -4px rgba(6, 78, 59, 0.08), 0 4px 10px -2px rgba(15, 23, 42, 0.03);
        }
    </style>
    <meta content="web_standard" name="shell-type" />
</head>