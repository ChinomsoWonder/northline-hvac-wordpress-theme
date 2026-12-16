module.exports = {
  content: [
  '../northline/**/*.php',
  '../northline/assets/js/**/*.js'
],
  theme: {
    extend: {
      colors: {
        navy: {
          950: '#071328',
          900: '#0B1B33',
          800: '#13284A',
          700: '#1D3761',
          600: '#2A4775',
        },
        ember: {
          DEFAULT: '#F26B1D',
          hover: '#DD5B10',
          btn: '#C24E0A',
          btnHover: '#A84308',
          soft: '#FDEEE3',
        },
        cream: {
          DEFAULT: '#FAF7F2',
          deep: '#F2EDE4',
        },
        line: {
          DEFAULT: '#E5E3DE',
          strong: '#D3D6DC',
          control: '#858E9C',
        },
        muted: '#586377',
      },
      fontFamily: {
        display: ['"Source Serif 4"', 'Georgia', 'serif'],
        sans: ['"Hanken Grotesk"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 1px 2px rgba(11,27,51,0.04), 0 4px 12px -4px rgba(11,27,51,0.06)',
        card: '0 1px 2px rgba(11,27,51,0.04), 0 12px 32px -12px rgba(11,27,51,0.16)',
        float:
          '0 2px 4px rgba(7,19,40,0.08), 0 24px 48px -12px rgba(7,19,40,0.45), 0 48px 96px -24px rgba(7,19,40,0.35)',
      },
    },
  },
  plugins: [],
};
