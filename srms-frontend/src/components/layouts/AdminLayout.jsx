import Sidebar from './Sidebar';
import Navbar from './Navbar';
import ChatbotWidget from '../ChatbotWidget';
import SystemHealthWidget from '../SystemHealthWidget';

export default function AdminLayout({ children }) {
  return (
    <div className="flex min-h-screen bg-slate-950 text-slate-100">
      <Sidebar />

      <div className="flex-1 bg-slate-900">
        <Navbar />

        <div className="p-6 md:p-8">
          <div className="space-y-6">
            <SystemHealthWidget />
            <div>{children}</div>
          </div>
        </div>
      </div>

      <ChatbotWidget />
    </div>
  );
}
