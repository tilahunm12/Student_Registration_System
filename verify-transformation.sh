#!/bin/bash

# 🔍 SRMS Enterprise Transformation - Verification Checklist
# This script verifies all components are in place

echo "🔍 SRMS Enterprise Frontend Transformation - Verification Checklist"
echo "================================================================="
echo ""

# Check Node modules
echo "✅ Checking dependencies..."
if [ -d "srms-frontend/node_modules/tailwindcss" ]; then
  echo "   ✓ Tailwind CSS installed"
else
  echo "   ✗ Tailwind CSS NOT found"
fi

if [ -d "srms-frontend/node_modules/framer-motion" ]; then
  echo "   ✓ Framer Motion installed"
else
  echo "   ✗ Framer Motion NOT found"
fi

if [ -d "srms-frontend/node_modules/lucide-react" ]; then
  echo "   ✓ Lucide Icons installed"
else
  echo "   ✗ Lucide Icons NOT found"
fi

echo ""
echo "✅ Checking configuration files..."

# Check files exist
files=(
  "srms-frontend/tailwind.config.js"
  "srms-frontend/postcss.config.js"
  "srms-frontend/src/index.css"
  "srms-frontend/src/utils/designSystem.js"
  "srms-frontend/src/components/ui/index.jsx"
  "srms-frontend/src/components/ui/advanced.jsx"
  "srms-frontend/src/components/layouts/PremiumLayout.jsx"
  "srms-frontend/src/components/PremiumAdminDashboard.jsx"
  "srms-frontend/src/pages/PremiumLanding.jsx"
  "srms-frontend/src/pages/PremiumLoginPage.jsx"
)

for file in "${files[@]}"; do
  if [ -f "$file" ]; then
    echo "   ✓ $file"
  else
    echo "   ✗ $file NOT FOUND"
  fi
done

echo ""
echo "✅ Checking documentation..."

docs=(
  "ENTERPRISE_TRANSFORMATION.md"
  "COMPONENT_LIBRARY.md"
)

for doc in "${docs[@]}"; do
  if [ -f "$doc" ]; then
    echo "   ✓ $doc"
  else
    echo "   ✗ $doc NOT FOUND"
  fi
done

echo ""
echo "================================================================="
echo "✨ Verification Complete!"
echo "================================================================="
echo ""
echo "🚀 Next Steps:"
echo "1. Run: npm run dev"
echo "2. Visit: http://localhost:5173"
echo "3. Login with test credentials"
echo "4. Review admin dashboard"
echo ""
echo "📚 Documentation:"
echo "• ENTERPRISE_TRANSFORMATION.md - Complete overview"
echo "• COMPONENT_LIBRARY.md - Component usage guide"
echo ""
echo "🎯 Next Phase: Page Redesigns"
echo "• Replace existing pages with new components"
echo "• Integrate Recharts for advanced charts"
echo "• Add command palette and search"
