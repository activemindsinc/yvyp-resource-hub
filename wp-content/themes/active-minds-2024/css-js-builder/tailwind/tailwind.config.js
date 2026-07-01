// Set Preflight flag and Tailwind Typography class name based on the build
// target.
let includePreflight, typographyClassName;
if ('editor' === process.env._TW_TARGET) {
	includePreflight = false;
	typographyClassName = 'block-editor-block-list__layout';
} else {
	includePreflight = true;
	typographyClassName = 'wysiwyg';
}

/** @type {import('tailwindcss').Config} */
module.exports = {
	presets: [
		// Manage Tailwind Typography's configuration in a separate file.
		require('./tailwind-typography.config.js'),
	],
	content: [
		// Ensure changes to PHP files and `theme.json` trigger a rebuild.
		'../**/*.php',
		'!../vendor/',
		'!./node_modules/',
		'../**/*.twig',
		'../theme.json',
		'../acf-json/*.json',
	],
	safelist: [
		// add classes that exist in WP page builder
		'bg-transparent',
		'bg-current',
		'bg-black',
		'bg-white',
		'bg-blue',
		'bg-blue-dark',
		'bg-blue-dark/85',
		'bg-blue-medium',
		'bg-blue-light',
		'bg-blue-light/85',
		'bg-blue-light/50',
		'bg-green',
		'bg-green-dark',
		'bg-green-medium',
		'bg-green-light',
		'bg-green-light/85',
		'bg-green-light/50',

		'text-current',
		'text-black',
		'text-gray',
		'text-white',
		'text-blue',
		'text-blue-dark',
		'text-blue-medium',
		'text-blue-light',
		'text-green',
		'text-green-dark',
		'text-green-medium',
		'text-green-light',

		'text-[18px]/[100%]',

		'blur-sm',
		'motion-safe:animate-bounce',

		'color-square',

		'pt-container-default',

		'pb-container-default',
		'pb-0',
		'pb-[32px]',
		'pb-[40px]',
		'pb-[80px]',
		'lg:pb-[40px]',
		'lg:pb-[80px]',
		'lg:pb-[120px]',
		'lg:pb-[160px]',

		'mb-has-bg',
		'mb-section-break',
		'mb-section-break-v2',
		'mb-section-break-has-bg',
		'mb-0',
		'mb-[12px]',
		'mb-[40px]',
		'mb-[80px]',
		'lg:mb-[80px]',
		'lg:mb-[120px]',

		'ml-[20px]',
		'ml-[40px]',

		'top-[32px]',
	],
	theme: {
		colors: {
			transparent: 'transparent',
			current: 'currentColor',
			black: '#000',

			// preferred spelling
			gray: {
				DEFAULT: '#333',
				light: '#6B7280',
			},
			// alias
			grey: {
				DEFAULT: '#333',
				light: '#6B7280',
			},

			white: '#FFF',
			blue: {
				DEFAULT: '#143D75',
				dark: '#143D75',
				medium: '#487ABD',
				light: '#DCEBF9',
			},
			green: {
				DEFAULT: '#A6BC09',
				dark: '#A6BC09',
				medium: '#C8E848',
				light: '#CBE98C',
			},
		},
		// @see https://tailwindcss.com/docs/customizing-spacing
		spacing: {
			0: 0,
			xs: '8px',
			sm: '16px',
			md: '24px',
			lg: '32px',
			xl: '40px',
		},
		// @see https://tailwindcss.com/docs/border-radius#customizing-your-theme
		borderRadius: {
			none: 0,
			DEFAULT: '16px',
			xs: '8px',
			sm: '16px',
			md: '24px',
			lg: '32px',
			xl: '40px',
			full: '100%',
		},
		// @see https://tailwindcss.com/docs/screens
		screens: {
			sm: '576px',
			md: '768px',
			lg: '1024px',
			xl: '1150px',
			'2xl': '1280px',
		},
		container: {
			center: true,
			// padding effectively sets the container max width
			// padding amount should be the difference between the screen size and the max container width, divided by 2
			padding: {
				DEFAULT: '20px', // 20px of space on either side for mobile
				sm: '20px', // (576 - 536)/2 = 40/2 = 20
				md: '20px', // (768 - 728)/2 = 40/2 = 20
				lg: '32px', // (1024 - 960)/2 = 64/2 = 32
				xl: '20px', // (1150 - 1110)/2 = 40/2 = 20
				'2xl': '85px', // (1280 - 1110)/2 = 170/2 = 85
			},
		},
		fontFamily: {
			georama: ['georama', 'arial', 'sans-serif'],
			poppins: ['poppins', 'sans-serif'],
		},
		fontSize: {
			// general
			navTitles: ['18px', '110%'],
			xs: ['12px', '150%'],

			// mobile
			mobileTitleXL: ['32px', '120%'],
			mobileTitleLG: ['26px', '120%'],
			mobileTitleMD: ['22px', '120%'],
			mobileTitleMDLink: ['22px', '120%'],
			mobileTitleSM: ['20px', '120%'],
			mobileTitleXS: ['16px', '120%'],
			mobileLead: ['22px', '130%'],
			mobileP1: ['18px', '140%'],
			mobileP2: ['16px', '130%'],
			mobileP3: ['14px', '125%'],
			mobileQuote: ['20px', '140%'],
			mobileLabel: ['12px', '120%'],
			mobileBtnMD: ['18px', '120%'],
			mobileBtnSM: ['16px', '130%'],

			// desktop
			desktopTitleXL: ['48px', '120%'],
			desktopTitleLG: ['38px', '120%'],
			desktopTitleMD: ['30px', '120%'],
			desktopTitleMDLink: ['30px', '120%'],
			desktopTitleSM: ['24px', '120%'],
			desktopTitleXS: ['20px', '120%'],
			desktopLead: ['26px', '132%'],
			desktopP1: ['22px', '140%'],
			desktopP2: ['18px', '132%'],
			desktopP3: ['16px', '132%'],
			desktopQuote: ['28px', '130%'],
			desktopLabel: ['13px', '120%'],
			desktopBtnMD: ['22px', '120%'],
			desktopBtnSM: ['18px', '132%'],
			desktopResourceCardTitle: ['28px', '120%'],
		},
		extend: {
			boxShadow: {
				collage: '0px 0px 9px 0px rgba(51, 51, 51, 0.25)',
				actionCard: '2px 4px 8px 0 rgba(159, 180, 7, 0.75)',
			},
			scale: {
				flip: '-1',
			},
			animation: {
				'spin-slow': 'spin 2s linear infinite',
			},
		},
	},
	corePlugins: {
		// Disable Preflight base styles in CSS targeting the editor.
		preflight: includePreflight,
	},
	plugins: [
		// Extract colors and widths from `theme.json`.
		require('@_tw/themejson')(require('../../theme.json')),

		// Add Tailwind Typography.
		require('@tailwindcss/typography')({
			className: typographyClassName,
		}),

		// Uncomment below to add additional first-party Tailwind plugins.
		require('@tailwindcss/forms'),
	],
};
