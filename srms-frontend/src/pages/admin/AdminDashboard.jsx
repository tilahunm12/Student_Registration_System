import { useEffect, useState } from 'react';
import PremiumLayout from '../../components/layouts/PremiumLayout';
import PremiumAdminDashboard from '../../components/PremiumAdminDashboard';
import { exportAnalytics, getAdminAnalytics, getAtRiskStudents } from '../../api/analytics';

export default function AdminDashboard() {
  const [analytics, setAnalytics] = useState(null);
  const [riskStudents, setRiskStudents] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const loadDashboard = async () => {
      try {
        const [analyticsResponse, riskResponse] = await Promise.all([
          getAdminAnalytics(),
          getAtRiskStudents({ limit: 8 }),
        ]);

        const analyticsData = analyticsResponse?.data?.data || {};
        const riskData = riskResponse?.data?.data || [];
        analyticsData.at_risk_students = riskData;

        setAnalytics(analyticsData);
        setRiskStudents(riskData);
      } catch (requestError) {
        setError(
          requestError.response?.data?.message ||
            'Unable to load analytics dashboard.'
        );
      } finally {
        setLoading(false);
      }
    };

    loadDashboard();
  }, []);

  const handleExport = async (format) => {
    const response = await exportAnalytics(format);
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    link.download = format === 'pdf' ? 'srms-analytics-summary.pdf' : 'srms-analytics-export.csv';
    link.click();
    window.URL.revokeObjectURL(url);
  };

  return (
    <PremiumLayout>
      <PremiumAdminDashboard
        analytics={analytics}
        loading={loading}
        error={error}
        onExport={handleExport}
      />
    </PremiumLayout>
  );
}
