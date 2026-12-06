import Svg, { Circle, Defs, G, Line, LinearGradient, Rect, Stop } from 'react-native-svg';

import { Brand } from '@/constants/theme';

/**
 * The AtelierDesk mark — a single running stitch: a dashed line threading
 * from a knot to a needle's eye. "The smallest unit of craft, and the
 * smallest unit of flow."
 */
export function StitchMark({
  size = 48,
  color = '#FFFFFF',
  strokeWidth = 3,
}: {
  size?: number;
  color?: string;
  strokeWidth?: number;
}) {
  return (
    <Svg width={size} height={size} viewBox="0 0 48 48" fill="none">
      <Line
        x1={11}
        y1={37}
        x2={37}
        y2={11}
        stroke={color}
        strokeWidth={strokeWidth}
        strokeLinecap="round"
        strokeDasharray="2 6"
      />
      <Circle cx={37} cy={11} r={3.4} fill={color} />
      <Circle cx={11} cy={37} r={2.6} fill={color} />
    </Svg>
  );
}

/**
 * The mark inside its rounded gradient tile (the app-icon / badge form).
 */
export function LogoBadge({
  size = 76,
  radiusRatio = 0.29,
  markColor = '#FFFFFF',
  gradient = [Brand.iris, Brand.irisDeep],
}: {
  size?: number;
  radiusRatio?: number;
  markColor?: string;
  gradient?: [string, string];
}) {
  const tile = 48; // viewBox units
  const mark = tile * 0.62; // mark size in viewBox units
  const scale = mark / 48; // mark's own 48-box scaled to fit
  const offset = (tile - mark) / 2;

  return (
    <Svg width={size} height={size} viewBox={`0 0 ${tile} ${tile}`}>
      <Defs>
        <LinearGradient id="atelierdesk-badge" x1="0" y1="0" x2="1" y2="1">
          <Stop offset="0%" stopColor={gradient[0]} />
          <Stop offset="100%" stopColor={gradient[1]} />
        </LinearGradient>
      </Defs>
      <Rect width={tile} height={tile} rx={radiusRatio * tile} fill="url(#atelierdesk-badge)" />
      <G transform={`translate(${offset},${offset}) scale(${scale})`}>
        <Line
          x1={11}
          y1={37}
          x2={37}
          y2={11}
          stroke={markColor}
          strokeWidth={3}
          strokeLinecap="round"
          strokeDasharray="2 6"
        />
        <Circle cx={37} cy={11} r={3.4} fill={markColor} />
        <Circle cx={11} cy={37} r={2.6} fill={markColor} />
      </G>
    </Svg>
  );
}
