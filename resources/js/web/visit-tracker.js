const trackerUrl = document.querySelector('meta[name="visit-tracker-url"]')?.content;
const trackerToken = document.querySelector('meta[name="visit-tracker-token"]')?.content;

const clickLabel = (element) => {
    const text = element.dataset.track
        || element.getAttribute('aria-label')
        || element.innerText
        || element.getAttribute('title')
        || element.querySelector('img')?.getAttribute('alt')
        || element.value
        || '';

    return text.replace(/\s+/g, ' ').trim().slice(0, 150);
};

if (trackerUrl && trackerToken) {
    document.addEventListener('click', (event) => {
        const element = event.target instanceof Element
            ? event.target.closest('a, button, [role="button"], input[type="submit"], [data-track]')
            : null;

        if (!element) {
            return;
        }

        const label = clickLabel(element);

        if (label === '') {
            return;
        }

        const body = new FormData();
        body.append('label', label);
        body.append('path', window.location.pathname);

        if (element instanceof HTMLAnchorElement && element.href) {
            body.append('target', element.href);
        }

        fetch(trackerUrl, {
            method: 'POST',
            body,
            keepalive: true,
            credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': trackerToken, Accept: 'application/json' },
        }).catch(() => {});
    }, { capture: true });
}
