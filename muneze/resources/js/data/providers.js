export const providers = [
  {
    id: 1, name: 'Alice M.', initials: 'AM', title: 'Plumber', category: 'Home repair',
    rating: 4.9, reviews: 48, location: 'City center', price: 12, unit: 'hour',
    bio: 'I fix leaks, install pipes and repair bathrooms. I have 8 years of experience and I bring my own tools.',
    phone: '0000 000 000', email: 'alice@example.com', hours: 'Mon - Sat, 8:00 - 18:00',
    services: [
      { name: 'Fix a leak', price: '$12 / hour' },
      { name: 'Install a sink', price: '$25' },
      { name: 'Bathroom repair', price: '$40' },
    ],
  },
  {
    id: 2, name: 'John K.', initials: 'JK', title: 'Mechanic', category: 'Automotive',
    rating: 4.8, reviews: 36, location: 'North district', price: 15, unit: 'hour',
    bio: 'I repair cars and motorbikes. I can come to your place for small jobs.',
    phone: '0000 000 001', email: 'john@example.com', hours: 'Mon - Fri, 8:00 - 17:00',
    services: [
      { name: 'Oil change', price: '$20' },
      { name: 'Brake repair', price: '$45' },
      { name: 'Engine check', price: '$15 / hour' },
    ],
  },
  {
    id: 3, name: 'Grace N.', initials: 'GN', title: 'IT support', category: 'Tech & IT',
    rating: 4.7, reviews: 29, location: 'City center', price: 10, unit: 'hour',
    bio: 'I help with computers, phones, Wi-Fi and small office networks.',
    phone: '0000 000 002', email: 'grace@example.com', hours: 'Mon - Sat, 9:00 - 18:00',
    services: [
      { name: 'Computer repair', price: '$10 / hour' },
      { name: 'Wi-Fi setup', price: '$25' },
      { name: 'Virus removal', price: '$20' },
    ],
  },
  {
    id: 4, name: 'Eric H.', initials: 'EH', title: 'House cleaner', category: 'Cleaning',
    rating: 4.9, reviews: 61, location: 'South district', price: 8, unit: 'hour',
    bio: 'I clean homes, offices and shops. I use safe products.',
    phone: '0000 000 003', email: 'eric@example.com', hours: 'Every day, 7:00 - 17:00',
    services: [
      { name: 'Home cleaning', price: '$8 / hour' },
      { name: 'Office cleaning', price: '$10 / hour' },
      { name: 'Window cleaning', price: '$15' },
    ],
  },
  {
    id: 5, name: 'Diane I.', initials: 'DI', title: 'Tutor', category: 'Education',
    rating: 4.8, reviews: 22, location: 'East district', price: 9, unit: 'hour',
    bio: 'I teach math and science to primary and secondary students.',
    phone: '0000 000 004', email: 'diane@example.com', hours: 'Mon - Fri, 15:00 - 20:00',
    services: [
      { name: 'Math lesson', price: '$9 / hour' },
      { name: 'Science lesson', price: '$9 / hour' },
      { name: 'Exam preparation', price: '$12 / hour' },
    ],
  },
  {
    id: 6, name: 'Paul N.', initials: 'PN', title: 'Courier', category: 'Delivery',
    rating: 4.6, reviews: 18, location: 'City center', price: 5, unit: 'trip',
    bio: 'I deliver packages and food quickly inside the city.',
    phone: '0000 000 005', email: 'paul@example.com', hours: 'Every day, 7:00 - 20:00',
    services: [
      { name: 'Small package', price: '$5 / trip' },
      { name: 'Food delivery', price: '$4 / trip' },
      { name: 'Same-day delivery', price: '$8 / trip' },
    ],
  },
];