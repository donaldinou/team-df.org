// Client module: the copy button of the legal notice. The address is never in
// the page: the button carries its two halves (data-local, data-domain) and
// this script joins them on click. The texts come from the dictionary through
// data attributes; the result goes into the role="status" live region and is
// cleared after a few seconds. On failure the message points to the address
// written (obfuscated) next to the button, which stays on screen.
const CLEAR_AFTER_MS = 5000;

function mount(button: HTMLButtonElement): void {
  const status =
    button.parentElement?.querySelector<HTMLElement>('[data-copy-status]');
  const { local, domain, copied, failed } = button.dataset;
  // No clipboard (insecure context, old browser): the button stays hidden and
  // the visitor copies the written address.
  if (!status || !local || !domain || !('clipboard' in navigator)) return;
  let timer: number | undefined;

  const announce = (message: string | undefined): void => {
    status.textContent = message ?? '';
    window.clearTimeout(timer);
    timer = window.setTimeout(() => {
      status.textContent = '';
    }, CLEAR_AFTER_MS);
  };

  button.addEventListener('click', () => {
    void navigator.clipboard.writeText(`${local}@${domain}`).then(
      () => {
        announce(copied);
      },
      () => {
        announce(failed);
      },
    );
  });
  button.dataset.ready = '';
}

for (const button of document.querySelectorAll<HTMLButtonElement>(
  '[data-copy-address]',
)) {
  mount(button);
}
