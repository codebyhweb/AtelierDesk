/**
 * AtelierDesk typography — from the brand book.
 *
 * - Space Grotesk → wordmark, UI labels, numbers & measurements
 * - Manrope         → body & long-form reading
 */

export const FontFamily = {
  // Space Grotesk
  grotesk: 'SpaceGrotesk_400Regular',
  groteskMedium: 'SpaceGrotesk_500Medium',
  groteskSemiBold: 'SpaceGrotesk_600SemiBold',
  groteskBold: 'SpaceGrotesk_700Bold',
  // Manrope
  body: 'Manrope_400Regular',
  bodyMedium: 'Manrope_500Medium',
  bodySemiBold: 'Manrope_600SemiBold',
  bodyBold: 'Manrope_700Bold',
  bodyExtraBold: 'Manrope_800ExtraBold',
} as const;

/** Backwards-compatible Fonts map (legacy template components). */
export const Fonts = {
  sans: FontFamily.body,
  rounded: FontFamily.groteskMedium,
  mono: 'monospace',
} as const;

/** Type scale from the brand book. */
export const TypeScale = {
  display: 64,
  heading: 34,
  subhead: 20,
  body: 16,
  small: 13,
  label: 12,
  caption: 11,
} as const;
