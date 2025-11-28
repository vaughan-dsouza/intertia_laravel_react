import { usePage, router } from '@inertiajs/react';
import { useEffect } from 'react';

const AuthProvider = ({ children }) => {
  const { props } = usePage();
  const user = props.auth?.user;
  useEffect(() => {
    if (!user) {
      router.visit('/login');
    }
  }, [user]);

  return children;
};

export default AuthProvider;
