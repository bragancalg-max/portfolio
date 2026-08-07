import { useCallback, useEffect, useState } from 'react';

type AsyncState<T> = {
  data: T | null;
  error: string | null;
  loading: boolean;
};

export function useAsyncResource<T>(loader: () => Promise<T>) {
  const [revision, setRevision] = useState(0);
  const [state, setState] = useState<AsyncState<T>>({
    data: null,
    error: null,
    loading: true,
  });

  useEffect(() => {
    let active = true;

    setState(current => ({ ...current, error: null, loading: true }));

    loader()
      .then(data => {
        if (active) setState({ data, error: null, loading: false });
      })
      .catch(error => {
        if (!active) return;

        const message =
          error instanceof Error ? error.message : 'Não foi possível carregar os dados.';

        setState(current => ({ ...current, error: message, loading: false }));
      });

    return () => {
      active = false;
    };
  }, [loader, revision]);

  const reload = useCallback(() => setRevision(value => value + 1), []);

  return { ...state, reload };
}
