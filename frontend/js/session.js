/* Shared session helpers (demo only: localStorage is NOT secure authentication). */
window.Session = (() => {
  const KEY = "glitchlesspplg_session";
  const get = () => {
    try { return JSON.parse(localStorage.getItem(KEY) || sessionStorage.getItem(KEY) || "null"); }
    catch (_) { return null; }
  };
  const clear = () => { localStorage.removeItem(KEY); sessionStorage.removeItem(KEY); };
  return { KEY, get, clear };
})();