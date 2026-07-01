module.exports = {
	theme: {
		extend: {
			typography: (theme) => ({
				/**
				 * Tailwind Typography’s default styles are opinionated, and
				 * you may need to override them if you have mockups to
				 * replicate. You can view the default modifiers here:
				 *
				 * https://github.com/tailwindlabs/tailwindcss-typography/blob/master/src/styles.js
				 */

				DEFAULT: {
					css: [
						{
							/**
							 * By default, max-width is set to 65 characters.
							 * This is a good default for readability, but
							 * often in conflict with client-supplied designs.
							 * A value of false removes the max-width property.
							 */
							maxWidth: false,

							/**
							 * You can customize your color theme below. The
							 * initial values are based upon the neutral gray
							 * scale theme, using the `primary` color from
							 * your `theme.json` file for links.
							 */
							'--tw-prose-body': theme('colors.gray'),
							'--tw-prose-headings': theme('colors.blue.DEFAULT'),
							'--tw-prose-lead': theme('colors.gray'),
							'--tw-prose-links': theme('colors.blue.DEFAULT'),
							'--tw-prose-bold': theme('colors.gray'),
							'--tw-prose-counters': theme('colors.gray'),
							'--tw-prose-bullets': theme('colors.gray'),
							'--tw-prose-hr': theme('colors.black.DEFAULT'),
							'--tw-prose-quotes': theme('colors.gray'),
							'--tw-prose-quote-borders': theme('colors.gray'),
							'--tw-prose-captions': theme('colors.gray'),
							'--tw-prose-code': theme('colors.gray.DEFAULT'),
							'--tw-prose-pre-code': theme('colors.white.DEFAULT'),
							'--tw-prose-pre-bg': theme('colors.black.DEFAULT'),
							'--tw-prose-th-borders': theme('colors.gray.DEFAULT'),
							'--tw-prose-td-borders': theme('colors.gray.DEFAULT'),

							/**
							 * Additional customizations
							 * @see https://tailwindcss.com/docs/typography-plugin#customizing-the-css
							 */

							color: theme('colors.gray'),
							fontSize: theme('fontSize.mobileP1[0]'),
							lineHeight: theme('fontSize.mobileP1[1]'),
							fontFamily: theme('fontFamily.georama').join(","),
							overflow: 'initial', // prevent showing 'auto' which causes scrollbars to show sometimes

							"li::marker": {
								color: theme('colors.gray'),
							},

							a: {
								color: theme('colors.blue.DEFAULT'),
								textDecoration: "underline",
								textUnderlineOffset: "2px",
								transition: "all .3s",
								"&:hover": {
									textUnderlineOffset: "4px",
									color: theme('colors.blue.dark'),
								},
								"&:active": {
									textUnderlineOffset: "4px",
									color: theme('colors.blue.dark'),
								},
								"&:focus": {
									textUnderlineOffset: "4px",
									color: theme('colors.blue.dark'),
								},
							},

							p: {
								marginTop: 0,
								marginBottom: "24px",
								"&:last-child": {
									marginBottom: 0,
								},
							},

							".p2": {
								marginTop: 0,
								marginBottom: "24px",
								fontSize: theme('fontSize.mobileP2[0]'),
								lineHeight: theme('fontSize.mobileP2[1]'),
								"&:last-child": {
									marginBottom: 0,
								},
							},

							em: {
								fontStyle: 'italic',
								fontVariationSettings: "'ital' 1",
							},

							strong: {
								// fontFamily: theme('fontFamily.georama').join(","),
								fontWeight: 700,
								// font-optical-sizing: auto;
								// font-weight: 700;
								// font-style: normal;
								// font-variation-settings: "wdth" 100;
							},


							h2: {
								marginBottom: "24px",
								fontSize: theme('fontSize.mobileTitleLG[0]'),
								lineHeight: theme('fontSize.mobileTitleLG[1]'),
								fontWeight: "700",
								fontFamily: theme('fontFamily.poppins').join(","),
								letterSpacing: "0.38px",
								color: theme('colors.blue'),
							},

							h3: {
								marginBottom: "8px",
								fontSize: theme('fontSize.mobileTitleMD[0]'),
								lineHeight: theme('fontSize.mobileTitleMD[1]'),
								fontWeight: "600",
								fontFamily: theme('fontFamily.georama').join(","),
								letterSpacing: "0.3px",
								color: theme('colors.blue'),
							},

							blockquote: {
								marginBottom: "24px",
								fontSize: theme('fontSize.mobileQuote[0]'),
								lineHeight: theme('fontSize.mobileQuote[1]'),
								fontWeight: "400",
								fontFamily: theme('fontFamily.georama').join(","),
								letterSpacing: "0.2px",
							},
						},
					],
				},
				lg: {
					css: [
						{
							fontSize: theme('fontSize.desktopP1[0]'),
							lineHeight: theme('fontSize.desktopP1[1]'),

							p: {
								fontSize: theme('fontSize.desktopP1[0]'),
								lineHeight: theme('fontSize.desktopP1[1]'),
							},
						},
					],
				},
				lightText: {
					css: [
						{
							color: theme('colors.white'),

							"li::marker": {
								color: theme('colors.white'),
							},

							h2: {
								color: theme('colors.white'),
							},

							h3: {
								color: theme('colors.white'),
							},

							a: {
								color: theme('colors.white'),
								textDecoration: "underline",
								textUnderlineOffset: "2px",
								transition: "all .3s",
								"&:hover": {
									color: theme('colors.white'),
									textUnderlineOffset: "4px",
								},
								"&:active": {
									color: theme('colors.white'),
									textUnderlineOffset: "4px",
								},
								"&:focus": {
									color: theme('colors.white'),
									textUnderlineOffset: "4px",
								},
							},
						}
					],
				},
				typoLead: {
					css: [
						{
							fontSize: theme('fontSize.mobileLead[0]'),
							lineHeight: theme('fontSize.mobileLead[1]'),
							fontWeight: "600",
							fontFamily: theme('fontFamily.georama').join(","),
						}
					],
				},
				typoLead_lg: {
					css: [
						{
							fontSize: theme('fontSize.desktopLead[0]'),
							lineHeight: theme('fontSize.desktopLead[1]'),
						}
					],
				},
				typoQuote: {
					css: [
						{
							fontSize: theme('fontSize.mobileQuote[0]'),
							lineHeight: theme('fontSize.mobileQuote[1]'),
							fontFamily: theme('fontFamily.georama').join(","),
							fontStyle: 'italic',
							fontVariationSettings: "'ital' 1",
							em: {
								fontStyle: 'normal',
								fontVariationSettings: "'ital' 0",
							},
						}
					],
				},
				typoQuote_lg: {
					css: [
						{
							fontSize: theme('fontSize.desktopQuote[0]'),
							lineHeight: theme('fontSize.desktopQuote[1]'),
						}
					],
				},
			}),
		},
	},
};