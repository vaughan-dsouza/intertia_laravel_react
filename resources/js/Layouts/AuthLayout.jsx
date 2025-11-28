import Layout from './Layout';
import AuthProvider from '@/AuthProvider';

const AuthLayout = ({ children }) => (
  <AuthProvider>
    <Layout>{children}</Layout>
  </AuthProvider>
);

export default AuthLayout;
