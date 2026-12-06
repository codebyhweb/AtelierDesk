import { Ionicons } from '@expo/vector-icons';
import { Modal, Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import type { QuickActionItem } from '@/components/ui/quick-action';

type QuickActionsSheetProps = {
  visible: boolean;
  onClose: () => void;
  actions: QuickActionItem[];
};

/** Bottom sheet of quick actions, opened from the dashboard FAB. */
export function QuickActionsSheet({ visible, onClose, actions }: QuickActionsSheetProps) {
  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={styles.overlay}>
        <Pressable style={styles.backdrop} onPress={onClose} accessibilityLabel="Close quick actions" />
        <View style={styles.sheet}>
          <View style={styles.handle} />
          <Text style={styles.title}>Quick actions</Text>
          <View style={styles.grid}>
            {actions.map((action) => (
              <Pressable
                key={action.label}
                accessibilityRole="button"
                onPress={() => {
                  onClose();
                  action.onPress?.();
                }}
                style={({ pressed }) => [styles.tile, pressed && styles.tilePressed]}>
                <View style={[styles.icon, action.bg ? { backgroundColor: action.bg } : null]}>
                  <Ionicons name={action.icon} size={20} color={Brand.iris} />
                </View>
                <Text style={styles.label}>{action.label}</Text>
              </Pressable>
            ))}
          </View>
        </View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    justifyContent: 'flex-end',
  },
  backdrop: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(28, 26, 34, 0.4)',
  },
  sheet: {
    backgroundColor: Brand.paper,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 28,
  },
  handle: {
    width: 38,
    height: 4,
    borderRadius: 2,
    backgroundColor: Brand.lineDark,
    alignSelf: 'center',
    marginBottom: 16,
  },
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginBottom: 14,
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  tile: {
    width: '48%',
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 16,
    flexDirection: 'column',
    gap: 10,
  },
  tilePressed: {
    opacity: 0.7,
  },
  icon: {
    width: 38,
    height: 38,
    borderRadius: 11,
    backgroundColor: Brand.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  label: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
});
