import { router } from 'expo-router';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, Avatar, BackHeader, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { STAFF } from '@/lib/mock-data';

export default function StaffScreen() {
  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Staff"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>5 members · 22 jobs assigned</Text>

        {STAFF.map((member) => (
          <View key={member.id} style={styles.row}>
            <Avatar initials={member.initials} color={member.color} size={42} />
            <View style={styles.middle}>
              <Text style={styles.name}>{member.name}</Text>
              <Text style={styles.role}>{member.role}</Text>
            </View>
            <Text
              style={[
                styles.pct,
                {
                  color:
                    member.pctTone === 'green' ? Brand.statusPaid : Brand.statusDue,
                },
              ]}>
              {member.pct}
            </Text>
          </View>
        ))}
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 16,
  },
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 14,
    marginBottom: 10,
  },
  middle: {
    flex: 1,
  },
  name: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  role: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  pct: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
  },
});
