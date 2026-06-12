# 📚 SRMS Enterprise Component Library - Quick Start

## 🎯 Import Patterns

### Basic Components
```jsx
import { 
  Card, 
  Button, 
  Badge, 
  StatCard, 
  Skeleton, 
  EmptyState, 
  Spinner, 
  Toast 
} from '@/components/ui';
```

### Advanced Components
```jsx
import { 
  Modal, 
  Alert, 
  Dropdown, 
  Tabs, 
  Table, 
  Drawer 
} from '@/components/ui/advanced';
```

### Layouts
```jsx
import PremiumLayout from '@/components/layouts/PremiumLayout';
import PremiumAdminDashboard from '@/components/PremiumAdminDashboard';
```

### Utilities
```jsx
import { animations, colors, spacing, shadows } from '@/utils/designSystem';
```

---

## 💎 Component Examples

### Card Component
```jsx
<Card elevated animated hover>
  <div className="p-6">
    <h2 className="text-xl font-bold text-white">Title</h2>
    <p className="text-slate-400 mt-2">Content goes here</p>
  </div>
</Card>

// Props:
// - elevated: boolean - adds shadow
// - animated: boolean - adds entrance animation
// - hover: boolean - adds hover effect
// - glassEffect: boolean - glassmorphism
// - gradient: boolean - gradient background
```

### Button Component
```jsx
<Button variant="primary" size="md" loading={false}>
  Click Me
</Button>

// Variants: primary, secondary, ghost, danger, success
// Sizes: xs, sm, md, lg, xl
// Props: loading, disabled, onClick
```

### StatCard (KPI Display)
```jsx
<StatCard
  label="Total Students"
  value="1,234"
  icon={Users}
  trend="up"
  trendLabel="12% increase"
  color="primary"
/>

// Colors: primary, success, warning, danger, accent
```

### Badge (Status Tags)
```jsx
<Badge variant="primary" size="md">
  Active
</Badge>

// Variants: default, primary, success, warning, danger, accent
// Sizes: sm, md, lg
```

### Skeleton (Loading States)
```jsx
<Skeleton width="w-full" height="h-12" count={3} />

// Props:
// - width: Tailwind width class
// - height: Tailwind height class
// - count: number of skeleton lines
```

### EmptyState (No Data)
```jsx
<EmptyState
  icon={Users}
  title="No students found"
  description="There are no students in this department yet."
  action={<Button>Add Student</Button>}
/>
```

### Spinner (Loading Indicator)
```jsx
<Spinner size="md" />

// Sizes: sm, md, lg, xl
```

---

## 🎛️ Advanced Components

### Modal Dialog
```jsx
const [isOpen, setIsOpen] = useState(false);

<Modal
  isOpen={isOpen}
  onClose={() => setIsOpen(false)}
  title="Create Student"
  size="md"
  footer={
    <>
      <Button variant="secondary" onClick={() => setIsOpen(false)}>
        Cancel
      </Button>
      <Button variant="primary">Create</Button>
    </>
  }
>
  {/* Form content */}
</Modal>
```

### Alert System
```jsx
<Alert
  type="success"
  title="Success"
  message="Student created successfully"
  onClose={() => {}}
/>

// Types: info, success, warning, error
```

### Dropdown Menu
```jsx
<Dropdown
  trigger={<Button>Menu</Button>}
  items={[
    { label: 'Edit', onClick: () => {} },
    { label: 'Delete', onClick: () => {} },
  ]}
  align="left"
/>
```

### Tabs Navigation
```jsx
<Tabs
  tabs={[
    { label: 'Overview', content: <div>Overview content</div> },
    { label: 'Details', content: <div>Details content</div> },
  ]}
  defaultTab={0}
  onChange={(index) => console.log(index)}
/>
```

### Data Table
```jsx
<Table
  headers={['Name', 'Email', 'Department']}
  rows={[
    ['John Doe', 'john@example.com', 'CS'],
    ['Jane Smith', 'jane@example.com', 'IT'],
  ]}
  loading={false}
/>
```

### Drawer (Side Panel)
```jsx
<Drawer
  isOpen={isOpen}
  onClose={() => setIsOpen(false)}
  title="Filters"
  position="right"
>
  {/* Filter content */}
</Drawer>
```

---

## 🎨 Tailwind Utility Classes

### Colors
```jsx
// Primary
className="text-primary-500 bg-primary-500/10 border-primary-500/30"

// Success, Warning, Danger, Accent
className="text-success-500 bg-success-500/10"
className="text-warning-500 bg-warning-500/10"
className="text-danger-500 bg-danger-500/10"
className="text-accent-500 bg-accent-500/10"

// Slate
className="text-slate-300 bg-slate-800/50"
```

### Spacing
```jsx
className="p-4 m-2 gap-6 space-y-3"
// All standard Tailwind spacing works
```

### Shadows
```jsx
className="shadow-md hover:shadow-lg"
className="shadow-glow-md hover:shadow-glow-lg"
className="shadow-elevation-2"
```

### Borders
```jsx
className="border border-slate-700/50 rounded-lg"
className="rounded-xl border-primary-500/30"
```

### Typography
```jsx
className="text-2xl font-bold text-white"
className="text-sm text-slate-400"
className="text-xs font-semibold uppercase"
```

### Animations
```jsx
className="animate-pulse animate-shimmer hover:scale-105 transition-all"
```

---

## 🏗️ Layout Structure

### Using PremiumLayout
```jsx
import PremiumLayout from '@/components/layouts/PremiumLayout';

export default function Dashboard() {
  return (
    <PremiumLayout role="admin">
      <div className="p-8 space-y-8">
        <h1 className="text-4xl font-bold">Dashboard</h1>
        
        {/* Your content */}
      </div>
    </PremiumLayout>
  );
}
```

### Using PremiumAdminDashboard
```jsx
import PremiumAdminDashboard from '@/components/PremiumAdminDashboard';

export default function AdminPage() {
  const [analytics, setAnalytics] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchAnalytics().then(data => {
      setAnalytics(data);
      setLoading(false);
    });
  }, []);

  return (
    <PremiumAdminDashboard
      analytics={analytics}
      loading={loading}
      error={null}
      onExport={(format) => exportAnalytics(format)}
    />
  );
}
```

---

## 🎬 Animation Patterns

### Using Framer Motion
```jsx
import { motion } from 'framer-motion';

<motion.div
  initial={{ opacity: 0, y: 20 }}
  animate={{ opacity: 1, y: 0 }}
  transition={{ duration: 0.4 }}
>
  Content
</motion.div>

// Use animation presets from designSystem
import { animations } from '@/utils/designSystem';

<motion.div {...animations.slideUp}>
  Content
</motion.div>
```

### Staggered Lists
```jsx
<motion.div
  variants={{
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
      },
    },
  }}
  initial="hidden"
  animate="visible"
>
  {items.map((item) => (
    <motion.div key={item.id} variants={itemVariants}>
      {item.content}
    </motion.div>
  ))}
</motion.div>
```

---

## 🔧 Design Tokens Reference

### Colors
```js
import { colors } from '@/utils/designSystem';

colors.primary        // #0ea5e9
colors.accent         // #a855f7
colors.success        // #22c55e
colors.warning        // #f59e0b
colors.danger         // #ef4444
colors.slate[300]     // #cbd5e1
```

### Shadows
```js
import { shadows } from '@/utils/designSystem';

shadows.md            // 0 4px 6px -1px
shadows.glow          // 0 0 20px rgba(14, 165, 233, 0.15)
shadows.elevation2    // 0 4px 6px rgba(0, 0, 0, 0.1)
```

### Animations
```js
import { animations } from '@/utils/designSystem';

animations.fadeIn
animations.slideUp
animations.slideDown
animations.scale
animations.staggerContainer
```

---

## 📋 Responsive Patterns

```jsx
// Mobile-first responsive grid
<div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  {/* Cards */}
</div>

// Responsive typography
<h1 className="text-2xl md:text-3xl lg:text-4xl font-bold">

// Responsive sidebar
<div className="hidden lg:block w-72">
  {/* Sidebar */}
</div>
```

---

## ✅ Best Practices

1. **Always use design tokens** from `tailwind.config.js`
2. **Wrap lists** with stagger animations
3. **Use Skeleton** components for loading states
4. **Always provide EmptyState** for empty data
5. **Accessibility:** Include labels, ARIA attributes
6. **Performance:** Use React.memo for expensive components
7. **Mobile-first:** Start with mobile styles
8. **Animations:** Keep them subtle (< 500ms usually)
9. **Colors:** Use semantic color names (success, danger, etc.)
10. **Consistency:** Use the same spacing/sizing scales

---

## 🚀 Performance Tips

- Use `useMemo` for expensive animations
- Lazy load modals/drawers content
- Use `React.forwardRef` for custom components
- Debounce search/filter inputs
- Use `AnimatePresence` for mount/unmount animations
- Avoid inline styles, use Tailwind classes

---

## 📱 Testing Components

```jsx
// Test a Card
import { render } from '@testing-library/react';
import { Card } from '@/components/ui';

test('renders card', () => {
  const { getByText } = render(
    <Card>
      <div>Test content</div>
    </Card>
  );
  expect(getByText('Test content')).toBeInTheDocument();
});
```

---

## 🎯 Next Steps

1. ✅ Replace all old UI with new components
2. ✅ Apply PremiumLayout to all pages
3. ✅ Add animations to all transitions
4. ✅ Integrate Recharts for charts
5. ✅ Build advanced features (command palette, search)
6. ✅ Test on mobile devices
7. ✅ Performance optimization
8. ✅ Accessibility audit

---

## 📞 Troubleshooting

### Components not showing correctly?
- Check if Tailwind is imported: `@import 'tailwindcss/base'`
- Ensure dark mode is enabled in tailwind.config.js
- Verify all color classes exist

### Animations not working?
- Check if Framer Motion is installed: `npm list framer-motion`
- Verify motion components are imported
- Check z-index with overlapping elements

### Responsive issues?
- Use mobile-first approach
- Test with browser DevTools
- Check breakpoints in tailwind.config.js

---

**Last Updated:** May 16, 2024
**Version:** 1.0 Enterprise Edition
