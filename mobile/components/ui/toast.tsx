import { Ionicons } from '@expo/vector-icons';
import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useRef,
  useState,
  type ReactNode,
} from 'react';
import { Animated, Pressable, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

export type ToastTone = 'success' | 'error' | 'info';

export type ToastOptions = {
  /** Bold heading shown above the message (optional). */
  title?: string;
  /** Main message text. */
  message: string;
  /** Visual tone — changes the icon + accent colour. Defaults to `info`. */
  tone?: ToastTone;
  /** Auto-dismiss delay in ms. Pass `0` to keep it open until dismissed. Defaults to 3200. */
  duration?: number;
};

type ToastContextValue = {
  show: (options: ToastOptions) => void;
  success: (message: string, title?: string) => void;
  error: (message: string, title?: string) => void;
  info: (message: string, title?: string) => void;
  hide: () => void;
};

const ToastContext = createContext<ToastContextValue | null>(null);

type IconName = React.ComponentProps<typeof Ionicons>['name'];

const TONE_META: Record<ToastTone, { icon: IconName; color: string }> = {
  success: { icon: 'checkmark-circle', color: Brand.statusPaid },
  error: { icon: 'alert-circle', color: Brand.statusOverdue },
  info: { icon: 'information-circle', color: Brand.iris },
};

/**
 * Customisable toast for error / success / info feedback.
 *
 * ```tsx
 * const toast = useToast();
 * toast.success('Account created', 'Welcome to AtelierDesk!');
 * toast.error('Login failed', 'Check your email and password.');
 * toast.show({ message: 'Saved', tone: 'info', duration: 0 });
 * ```
 */
export function useToast(): ToastContextValue {
  const ctx = useContext(ToastContext);
  if (!ctx) {
    throw new Error('useToast must be used within a <ToastProvider>.');
  }
  return ctx;
}

/**
 * Wraps the app and renders one animated toast pinned to the top-right corner.
 * Place it once at the root layout so toasts survive navigation.
 */
export function ToastProvider({ children }: { children: ReactNode }) {
  const insets = useSafeAreaInsets();
  const [toast, setToast] = useState<ToastOptions | null>(null);
  const anim = useRef(new Animated.Value(0)).current; // 0 = hidden, 1 = visible
  const timer = useRef<ReturnType<typeof setTimeout> | null>(null);

  const clearTimer = useCallback(() => {
    if (timer.current) {
      clearTimeout(timer.current);
      timer.current = null;
    }
  }, []);

  const hide = useCallback(() => {
    clearTimer();
    anim.stopAnimation();
    Animated.timing(anim, { toValue: 0, duration: 200, useNativeDriver: true }).start(() => {
      setToast(null);
    });
  }, [anim, clearTimer]);

  const show = useCallback(
    (options: ToastOptions) => {
      clearTimer();
      anim.stopAnimation();
      setToast(options);
      anim.setValue(0);
      Animated.timing(anim, { toValue: 1, duration: 260, useNativeDriver: true }).start();

      const duration = options.duration ?? 3200;
      if (duration > 0) {
        timer.current = setTimeout(hide, duration);
      }
    },
    [anim, clearTimer, hide],
  );

  const success = useCallback(
    (message: string, title?: string) => show({ message, title, tone: 'success' }),
    [show],
  );
  const error = useCallback(
    (message: string, title?: string) => show({ message, title, tone: 'error' }),
    [show],
  );
  const info = useCallback(
    (message: string, title?: string) => show({ message, title, tone: 'info' }),
    [show],
  );

  useEffect(() => clearTimer, [clearTimer]);

  const value = useMemo(
    () => ({ show, success, error, info, hide }),
    [show, success, error, info, hide],
  );

  const meta = toast ? TONE_META[toast.tone ?? 'info'] : null;

  return (
    <ToastContext.Provider value={value}>
      {children}

      {toast && meta ? (
        <View
          pointerEvents="box-none"
          style={[styles.host, { top: insets.top + 8 }]}>
          <Animated.View
            accessibilityLiveRegion="polite"
            style={[styles.toast, { opacity: anim, transform: [{ translateY: anim.interpolate({ inputRange: [0, 1], outputRange: [-16, 0] }) }] }]}>
            <View style={[styles.accent, { backgroundColor: meta.color }]} />
            <Ionicons name={meta.icon} size={22} color={meta.color} />
            <View style={styles.content}>
              {toast.title ? <Text style={styles.title}>{toast.title}</Text> : null}
              <Text style={styles.message}>{toast.message}</Text>
            </View>
            <Pressable
              accessibilityRole="button"
              accessibilityLabel="Dismiss notification"
              onPress={hide}
              hitSlop={8}
              style={styles.close}>
              <Ionicons name="close" size={18} color={Brand.slateLight} />
            </Pressable>
          </Animated.View>
        </View>
      ) : null}
    </ToastContext.Provider>
  );
}

const styles = StyleSheet.create({
  host: {
    position: 'absolute',
    left: 0,
    right: 0,
    alignItems: 'flex-end',
    paddingHorizontal: 12,
  },
  toast: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    maxWidth: '94%',
    backgroundColor: Brand.white,
    borderRadius: 16,
    borderWidth: 1,
    borderColor: Brand.line,
    paddingVertical: 12,
    paddingRight: 12,
    paddingLeft: 14,
    shadowColor: Brand.ink,
    shadowOpacity: 0.1,
    shadowRadius: 18,
    shadowOffset: { width: 0, height: 8 },
    elevation: 6,
  },
  accent: {
    position: 'absolute',
    left: 0,
    top: 12,
    bottom: 12,
    width: 4,
    borderRadius: 2,
  },
  content: {
    flex: 1,
    paddingLeft: 2,
  },
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
    marginBottom: 2,
  },
  message: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    lineHeight: 18,
    color: Brand.slate,
  },
  close: {
    marginLeft: 4,
  },
});
