import { useEffect, useState, useMemo } from 'react';
import axios from 'axios';
import AdminLayout from '../../components/layouts/AdminLayout';
import { Card, Button, Badge, Skeleton } from '../../components/ui';
import { Users, UserPlus, Trash2, Edit2, Shield, Mail, Key, Sparkles, Filter } from 'lucide-react';
import toast from 'react-hot-toast';

const ensureArray = (val) => {
  if (Array.isArray(val)) return val;
  if (val && typeof val === 'object') return Object.values(val);
  return [];
};

const roleMap = {
  1: { name: 'Admin', variant: 'danger' },
  2: { name: 'Registrar', variant: 'warning' },
  3: { name: 'Department Head', variant: 'accent' },
  4: { name: 'Instructor', variant: 'primary' },
  5: { name: 'Student', variant: 'success' },
};

export default function UsersPage() {
  const [users, setUsers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [firstName, setFirstName] = useState('');
  const [lastName, setLastName] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [roleId, setRoleId] = useState('');
  const [editingUser, setEditingUser] = useState(null);
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    const token = localStorage.getItem('auth_token');
    axios.get('http://127.0.0.1:8000/api/users', {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })
    .then((response) => {
      setUsers(response.data || []);
    })
    .catch(() => {
      toast.error('Failed to load user directory.');
    })
    .finally(() => {
      setLoading(false);
    });
  }, []);

  const clearForm = () => {
    setEditingUser(null);
    setFirstName('');
    setLastName('');
    setEmail('');
    setPassword('');
    setRoleId('');
  };

  const createUser = async (e) => {
    e.preventDefault();
    setSubmitting(true);
    const token = localStorage.getItem('auth_token');

    try {
      const response = await axios.post(
        'http://127.0.0.1:8000/api/users',
        {
          first_name: firstName,
          last_name: lastName,
          email,
          password,
          role_id: roleId,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );

      setUsers([...users, response.data.user]);
      clearForm();
      toast.success('User profile created successfully!');
    } catch (error) {
      console.error(error);
      toast.error('Failed to create new user profile.');
    } finally {
      setSubmitting(false);
    }
  };

  const updateUser = async (e) => {
    e.preventDefault();
    if (!editingUser) return;
    setSubmitting(true);
    const token = localStorage.getItem('auth_token');

    try {
      const response = await axios.put(
        `http://127.0.0.1:8000/api/users/${editingUser.id}`,
        {
          first_name: firstName,
          last_name: lastName,
          email,
          role_id: roleId,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      );

      setUsers(
        users.map((user) =>
          user.id === editingUser.id ? response.data.user : user
        )
      );
      clearForm();
      toast.success('User profile updated successfully!');
    } catch (error) {
      console.error(error);
      toast.error('Failed to update user profile.');
    } finally {
      setSubmitting(false);
    }
  };

  const deleteUser = async (id) => {
    const confirmDelete = window.confirm(
      'Are you sure you want to delete this user profile?'
    );

    if (!confirmDelete) return;
    const token = localStorage.getItem('auth_token');

    try {
      await axios.delete(`http://127.0.0.1:8000/api/users/${id}`, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      setUsers(users.filter((user) => user.id !== id));
      toast.success('User profile deleted.');
    } catch (error) {
      console.error(error);
      toast.error('Failed to delete user profile.');
    }
  };

  const activeUsers = useMemo(() => ensureArray(users), [users]);

  return (
    <AdminLayout>
      <div className="space-y-8">
        {/* Header Summary */}
        <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <div>
            <h1 className="text-3xl font-bold tracking-tight text-white flex items-center gap-2">
              <Users className="w-8 h-8 text-primary-400" /> User Directory
            </h1>
            <p className="text-slate-400 text-sm mt-1">
              Administer credentials, assign academic roles, and manage permissions.
            </p>
          </div>
          <div className="flex items-center gap-2 rounded-full bg-slate-950 border border-slate-800 px-4 py-2 text-xs font-semibold text-slate-300">
            <Sparkles className="w-3.5 h-3.5 text-primary-400" /> 
            <span>{activeUsers.length} Registry Profiles</span>
          </div>
        </div>

        {/* Unified Layout Split */}
        <div className="grid gap-8 lg:grid-cols-[1fr_2fr] items-start">
          
          {/* Left Panel Form card */}
          <Card elevated glassEffect className="p-6 space-y-6">
            <div className="flex items-center gap-2">
              <div className="w-8 h-8 rounded-lg bg-primary-500/10 border border-primary-500/20 flex items-center justify-center text-primary-400">
                <UserPlus className="w-4.5 h-4.5" />
              </div>
              <h2 className="text-lg font-bold text-white">
                {editingUser ? 'Edit Registry Profile' : 'New Registry Profile'}
              </h2>
            </div>

            <form onSubmit={editingUser ? updateUser : createUser} className="space-y-4">
              <div className="grid gap-4 sm:grid-cols-2">
                <div className="space-y-1">
                  <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">First Name</label>
                  <input
                    type="text"
                    placeholder="First Name"
                    value={firstName}
                    onChange={(e) => setFirstName(e.target.value)}
                    className="w-full text-xs text-white rounded-lg border border-slate-800 bg-slate-950/70 p-2.5 outline-none focus:border-primary-500/30 transition-all"
                    required
                  />
                </div>
                <div className="space-y-1">
                  <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Last Name</label>
                  <input
                    type="text"
                    placeholder="Last Name"
                    value={lastName}
                    onChange={(e) => setLastName(e.target.value)}
                    className="w-full text-xs text-white rounded-lg border border-slate-800 bg-slate-950/70 p-2.5 outline-none focus:border-primary-500/30 transition-all"
                    required
                  />
                </div>
              </div>

              <div className="space-y-1">
                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Email Address</label>
                <div className="relative">
                  <Mail className="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                  <input
                    type="email"
                    placeholder="name@university.edu"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    className="w-full text-xs text-white rounded-lg border border-slate-800 bg-slate-950/70 pl-10 pr-3 p-2.5 outline-none focus:border-primary-500/30 transition-all"
                    required
                  />
                </div>
              </div>

              <div className="space-y-1">
                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Access Password</label>
                <div className="relative">
                  <Key className="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                  <input
                    type="password"
                    placeholder={editingUser ? '•••••••• (Leave blank to keep current)' : 'Password'}
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    className="w-full text-xs text-white rounded-lg border border-slate-800 bg-slate-950/70 pl-10 pr-3 p-2.5 outline-none focus:border-primary-500/30 transition-all"
                    required={!editingUser}
                  />
                </div>
              </div>

              <div className="space-y-1">
                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Access Role</label>
                <div className="relative">
                  <Shield className="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                  <select
                    value={roleId}
                    onChange={(e) => setRoleId(e.target.value)}
                    className="w-full text-xs text-white rounded-lg border border-slate-800 bg-slate-950/70 pl-10 pr-3 p-2.5 outline-none focus:border-primary-500/30 cursor-pointer transition-all"
                    required
                  >
                    <option value="" className="bg-slate-900">Select Role</option>
                    <option value="1" className="bg-slate-900">Admin</option>
                    <option value="2" className="bg-slate-900">Registrar</option>
                    <option value="3" className="bg-slate-900">Department Head</option>
                    <option value="4" className="bg-slate-900">Instructor</option>
                    <option value="5" className="bg-slate-900">Student</option>
                  </select>
                </div>
              </div>

              <div className="flex flex-wrap gap-2.5 pt-2">
                <Button 
                  type="submit" 
                  variant={editingUser ? 'success' : 'primary'}
                  size="sm"
                  loading={submitting}
                  className="flex-1 text-xs"
                >
                  {editingUser ? 'Update Profile' : 'Register Profile'}
                </Button>
                {editingUser && (
                  <Button 
                    type="button" 
                    variant="secondary"
                    size="sm"
                    onClick={clearForm}
                    className="text-xs"
                  >
                    Cancel
                  </Button>
                )}
              </div>
            </form>
          </Card>

          {/* Right Panel Table card */}
          <Card elevated className="p-6">
            <div className="flex items-center justify-between mb-6">
              <h2 className="text-lg font-bold text-white flex items-center gap-2">
                <Filter className="w-5 h-5 text-primary-400" /> Registered Accounts
              </h2>
              <span className="text-xs text-slate-500 font-semibold uppercase tracking-wider">Academic Roster</span>
            </div>

            {loading ? (
              <div className="space-y-4">
                <Skeleton height="h-10" count={5} className="rounded-xl" />
              </div>
            ) : activeUsers.length === 0 ? (
              <div className="text-center py-20 border border-dashed border-slate-800 rounded-2xl">
                <Users className="w-12 h-12 text-slate-700 mx-auto mb-4 animate-pulse" />
                <p className="text-sm font-semibold text-slate-400">No registered profiles in directory</p>
              </div>
            ) : (
              <div className="w-full overflow-x-auto rounded-xl border border-slate-800/80 bg-slate-950/40">
                <table className="w-full text-left border-collapse">
                  <thead>
                    <tr className="border-b border-slate-800/60 bg-slate-950">
                      <th className="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Name</th>
                      <th className="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Email Address</th>
                      <th className="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Access Role</th>
                      <th className="p-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {activeUsers.map((user, idx) => {
                      const roleConfig = roleMap[user.role_id] || { name: user.role?.name || 'Roster', variant: 'default' };

                      return (
                        <tr 
                          key={user.id || idx}
                          className="border-b border-slate-900 hover:bg-slate-900/30 transition-colors"
                        >
                          <td className="p-4 text-xs font-bold text-white">
                            {user.first_name} {user.last_name}
                          </td>
                          <td className="p-4 text-xs text-slate-400">
                            {user.email}
                          </td>
                          <td className="p-4 text-xs">
                            <Badge variant={roleConfig.variant} size="sm">
                              {roleConfig.name}
                            </Badge>
                          </td>
                          <td className="p-4 text-center">
                            <div className="inline-flex gap-1.5 justify-center">
                              <motion.button
                                type="button"
                                whileHover={{ scale: 1.1 }}
                                whileTap={{ scale: 0.9 }}
                                onClick={() => {
                                  setEditingUser(user);
                                  setFirstName(user.first_name || '');
                                  setLastName(user.last_name || '');
                                  setEmail(user.email || '');
                                  setPassword('');
                                  setRoleId(user.role_id || '');
                                  toast.success(`Loading ${user.first_name}'s profile...`);
                                }}
                                className="p-2 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-300 hover:bg-amber-500/20 transition-all"
                                aria-label={`Edit ${user.first_name}`}
                              >
                                <Edit2 className="w-3.5 h-3.5" />
                              </motion.button>
                              <motion.button
                                type="button"
                                whileHover={{ scale: 1.1 }}
                                whileTap={{ scale: 0.9 }}
                                onClick={() => deleteUser(user.id)}
                                className="p-2 rounded-lg bg-danger-500/10 border border-danger-500/20 text-danger-300 hover:bg-danger-500/20 transition-all"
                                aria-label={`Delete ${user.first_name}`}
                              >
                                <Trash2 className="w-3.5 h-3.5" />
                              </motion.button>
                            </div>
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              </div>
            )}
          </Card>
        </div>
      </div>
    </AdminLayout>
  );
}