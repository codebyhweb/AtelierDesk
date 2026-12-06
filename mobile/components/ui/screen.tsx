import {
  KeyboardAvoidingView,
  Platform,
  ScrollView,
  StyleSheet,
  type StyleProp,
  type ViewStyle,
} from 'react-native';
import { SafeAreaView, type Edge } from 'react-native-safe-area-context';

import { Brand } from '@/constants/theme';

type ScreenProps = {
  children: React.ReactNode;
  /** Background colour (defaults to Paper). */
  bg?: string;
  edges?: Edge[];
  style?: StyleProp<ViewStyle>;
  /** Wrap content in a ScrollView so it stays reachable above the keyboard. */
  scroll?: boolean;
  /** Keep the focused input above the keyboard (iOS). Ignored unless `scroll`. */
  keyboardAvoiding?: boolean;
  /** Applied to the ScrollView content container (e.g. flexGrow). */
  contentContainerStyle?: StyleProp<ViewStyle>;
};

/** Full-screen SafeArea container used by the auth flow. */
export function Screen({
  children,
  bg = Brand.paper,
  edges = ['top', 'bottom'],
  style,
  scroll = false,
  keyboardAvoiding = true,
  contentContainerStyle,
}: ScreenProps) {
  let body: React.ReactNode = children;

  if (scroll) {
    const scrollView = (
      <ScrollView
        style={styles.flex}
        contentContainerStyle={[styles.scrollContent, contentContainerStyle]}
        keyboardShouldPersistTaps="handled"
        showsVerticalScrollIndicator={false}>
        {children}
      </ScrollView>
    );

    body = keyboardAvoiding ? (
      <KeyboardAvoidingView
        style={styles.flex}
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
        {scrollView}
      </KeyboardAvoidingView>
    ) : (
      scrollView
    );
  }

  return (
    <SafeAreaView style={[styles.screen, { backgroundColor: bg }, style]} edges={edges}>
      {body}
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
  },
  flex: {
    flex: 1,
  },
  scrollContent: {
    flexGrow: 1,
  },
});
