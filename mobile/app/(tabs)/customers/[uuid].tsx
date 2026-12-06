import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useCallback, useState } from 'react';
import { Alert, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  Avatar,
  BackHeader,
  Button,
  ErrorView,
  LoadingView,
  Screen,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { archiveCustomer, fetchCustomer, formatNaira } from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

export default function CustomerProfileScreen() {
  const toast = useToast();
  const { uuid } = useLocalSearchParams<{ uuid: string }>();
  const customerId = Array.isArray(uuid) ? uuid[0] : uuid;

  const { data, loading, error, refresh } = useApiData(
    useCallback(() => {
      if (!customerId) return Promise.reject(new Error('Customer not found.'));
      return fetchCustomer(customerId);
    }, [customerId]),
    [customerId],
  );
  const [archiving, setArchiving] = useState(false);

  const customer = data?.customer;

  const confirmArchive = () => {
    if (!customer) return;
    Alert.alert(
      'Archive customer',
      `Move ${customer.name} to your archive? They can be restored later.`,
      [
        { text: 'Cancel', style: 'cancel' },
        {
          text: 'Archive',
          style: 'destructive',
          onPress: async () => {
            setArchiving(true);
            try {
              await archiveCustomer(customer.id);
              toast.success('Customer archived.', 'Done');
              router.back();
            } catch (e) {
              toast.error(
                e instanceof Error ? e.message : 'Could not archive the customer.',
                'Archive failed',
              );
            } finally {
              setArchiving(false);
            }
          },
        },
      ],
    );
  };

  const rows: { icon: IoniconName; label: string; value: string }[] = [
    { icon: 'call-outline', label: 'Phone', value: customer?.phone || '—' },
    { icon: 'mail-outline', label: 'Email', value: customer?.email || '—' },
    { icon: 'location-outline', label: 'Address', value: customer?.address || '—' },
  ];

  const meta =
    customer == null
      ? ''
      : `${customer.order_count} order${customer.order_count === 1 ? '' : 's'}` +
        (customer.balance > 0.01
          ? ` · ${formatNaira(customer.balance)} balance`
          : ' · paid up');

  return (
    <Screen>
      <StatusBar style="dark" />

      <View style={styles.headerPad}>
        <AppHeader
          title="Customer"
          searchable={false}
          left={
            <BackHeader
              variant="round"
              label="Customers"
              onPress={() => router.back()}
              style={{ marginBottom: 0 }}
            />
          }
        />
      </View>

      {loading && !data ? (
        <View style={styles.stateWrap}>
          <LoadingView label="Loading customer…" />
        </View>
      ) : error && !data ? (
        <View style={styles.stateWrap}>
          <ErrorView message={error} onRetry={refresh} />
        </View>
      ) : !customer ? (
        <View style={styles.stateWrap}>
          <ErrorView message="Customer not found." onRetry={refresh} />
        </View>
      ) : (
        <ScrollView
          contentContainerStyle={styles.body}
          showsVerticalScrollIndicator={false}
          refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
          <View style={styles.profile}>
            <Avatar initials={customer.initials} color={customer.color} size={64} />
            <Text style={styles.name}>{customer.name}</Text>
            <Text style={styles.meta}>{meta}</Text>
          </View>

          <View style={styles.card}>
            {rows.map((row, i) => (
              <View key={row.label} style={[styles.row, i < rows.length - 1 && styles.divider]}>
                <View style={styles.iconTile}>
                  <Ionicons name={row.icon} size={18} color={Brand.iris} />
                </View>
                <View style={styles.rowBody}>
                  <Text style={styles.rowLabel}>{row.label}</Text>
                  <Text style={styles.rowValue}>{row.value}</Text>
                </View>
              </View>
            ))}
          </View>

          <Button
            label="Measurements"
            onPress={() =>
              router.push({
                pathname: '/customers/measurements/[uuid]',
                params: { uuid: customer.id },
              })
            }
            style={styles.editBtn}
          />
          <Button
            label="Edit customer"
            variant="outline"
            onPress={() =>
              router.push({ pathname: '/customers/add', params: { uuid: customer.id } })
            }
            style={styles.editBtn}
          />
          <Button
            label="Archive customer"
            variant="ghost"
            loading={archiving}
            onPress={confirmArchive}
            style={styles.archiveBtn}
          />
        </ScrollView>
      )}
    </Screen>
  );
}

const styles = StyleSheet.create({
  stateWrap: {
    flex: 1,
    justifyContent: 'center',
  },
  headerPad: {
    paddingHorizontal: 20,
    paddingTop: 8,
  },
  body: {
    paddingTop: 4,
    paddingHorizontal: 20,
    paddingBottom: 32,
  },
  profile: {
    alignItems: 'center',
    marginTop: 12,
    marginBottom: 22,
  },
  name: {
    marginTop: 12,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 22,
    color: Brand.ink,
  },
  meta: {
    marginTop: 4,
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    overflow: 'hidden',
  },
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    padding: 16,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  iconTile: {
    width: 38,
    height: 38,
    borderRadius: 11,
    backgroundColor: Brand.mint,
    alignItems: 'center',
    justifyContent: 'center',
  },
  rowBody: {
    flex: 1,
  },
  rowLabel: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slateLight,
  },
  rowValue: {
    marginTop: 2,
    fontFamily: FontFamily.groteskMedium,
    fontSize: 14,
    color: Brand.ink,
  },
  editBtn: {
    marginTop: 20,
  },
  archiveBtn: {
    marginTop: 8,
  },
});
