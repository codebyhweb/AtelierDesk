/**
 * AtelierDesk design system — brand tokens from the brand book.
 * Iris, Ink, Terracotta, Paper, Slate & Line, plus status colours.
 */

import { Fonts } from '@/constants/typography';

/** Raw brand palette. */
export const Brand = {
  iris: '#0E7A66',
  irisDeep: '#0A5647',
  irisSoft: '#3F8C74',
  mint: '#E4F1EC',
  ink: '#1C1A22',
  terracotta: '#C0714A',
  paper: '#FAF8F5',
  paperWarm: '#EFEBE4',
  white: '#FFFFFF',
  slate: '#6B6672',
  slateLight: '#9A94A0',
  line: '#E9E5DF',
  lineDark: '#CFC8BF',
  sand: '#FBF0DA',
  clay: '#F7E3DF',
  lavender: '#EDEAF7',
  /** Status — paid / on track */
  statusPaid: '#3F8C74',
  /** Status — due soon / balance */
  statusDue: '#C99A3F',
  /** Status — overdue */
  statusOverdue: '#C0503F',
} as const;

const tintLight = Brand.iris;
const tintDark = Brand.iris;

export const Colors = {
  light: {
    text: Brand.ink,
    background: Brand.paper,
    tint: tintLight,
    icon: Brand.slate,
    tabIconDefault: Brand.slateLight,
    tabIconSelected: tintLight,
    card: Brand.white,
    border: Brand.line,
  },
  dark: {
    text: Brand.paper,
    background: Brand.ink,
    tint: tintDark,
    icon: '#9BA1A6',
    tabIconDefault: Brand.slateLight,
    tabIconSelected: tintDark,
    card: '#24222B',
    border: '#33313A',
  },
};

export type ThemeColors = (typeof Colors)['light'];

export { Fonts };
