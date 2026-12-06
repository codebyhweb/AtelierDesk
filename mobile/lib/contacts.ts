import * as Contacts from 'expo-contacts';

/** A contact as the customer form needs it. */
export interface PickedContact {
  name: string;
  phone: string;
  email: string;
  address: string;
}

/** Ask for (and remember) contacts permission. True when granted. */
export async function ensureContactsPermission(): Promise<boolean> {
  try {
    const result = await Contacts.requestPermissionsAsync();
    return result.granted;
  } catch {
    return false;
  }
}

/** Load every contact on the device (paginated). */
export async function loadContacts(): Promise<PickedContact[]> {
  const out: PickedContact[] = [];
  let offset = 0;
  const pageSize = 500;

  const fields = [
    Contacts.Fields.Name,
    Contacts.Fields.PhoneNumbers,
    Contacts.Fields.Emails,
    Contacts.Fields.Addresses,
  ];

  try {
    for (;;) {
      const { data, hasNextPage } = await Contacts.getContactsAsync({
        fields,
        pageOffset: offset,
        pageSize,
      });

      for (const c of data) {
        const name = (c.name ?? '').trim();
        if (name === '') continue;
        out.push({
          name,
          phone: c.phoneNumbers?.[0]?.number?.trim() ?? '',
          email: c.emails?.[0]?.email?.trim() ?? '',
          address: c.addresses?.[0] ? formatAddress(c.addresses[0]) : '',
        });
      }

      if (!hasNextPage) break;
      offset += pageSize;
    }
  } catch {
    // Return whatever we loaded so far.
  }

  return out;
}

function formatAddress(a: Contacts.Address): string {
  return [a.street, a.city, a.region, a.postalCode, a.country].filter(Boolean).join(', ');
}
