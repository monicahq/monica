// SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/*
 * A browser sends a form again on every press of its button, so somebody pressing twice on a slow
 * connection records the same thing twice. A form is sent once, and its button shows that it is
 * working when the answer takes longer than a moment.
 *
 * Alpine Ajax refuses a second press by itself and stops the event before it reaches the window, so
 * the forms it sends only gain the working state.
 */
const WORKING_DELAY = 150;

const pressedButtons = new WeakMap();
const sentForms = new Map();

const startWorking = (form) => {
    const button = pressedButtons.get(form);

    if (!button) {
        return () => {};
    }

    // Inside the form, because an open dialog hides the rest of the page from screen readers.
    const announcement = document.createElement('span');
    announcement.className = 'sr-only';
    announcement.setAttribute('role', 'status');
    form.append(announcement);

    const timer = setTimeout(() => {
        button.setAttribute('aria-busy', 'true');
        announcement.textContent = document.querySelector('meta[name="working-label"]')?.content ?? '';
    }, WORKING_DELAY);

    return () => {
        clearTimeout(timer);
        button.removeAttribute('aria-busy');
        announcement.remove();
    };
};

const release = (form) => {
    sentForms.get(form)?.();
    sentForms.delete(form);
};

const releaseAll = () => [...sentForms.keys()].forEach(release);

const formSubmission = () => {
    // A form sent by a script, after a password is confirmed for example, names no button: its first one stands for it.
    window.addEventListener(
        'submit',
        (event) => {
            const button = event.submitter ?? [...event.target.elements].find((element) => element.type === 'submit');

            pressedButtons.set(event.target, button);
        },
        { capture: true },
    );

    window.addEventListener('submit', (event) => {
        const form = event.target;

        if (event.defaultPrevented || form.getAttribute('method')?.toLowerCase() !== 'post' || 'keepsPage' in form.dataset) {
            return;
        }

        if (sentForms.has(form)) {
            event.preventDefault();

            return;
        }

        sentForms.set(form, startWorking(form));
    });

    // The Back button can bring the page back as it was left, with its form still marked as sent.
    window.addEventListener('pageshow', releaseAll);
    // The Stop button leaves the page open without an answer, so the form can be sent again.
    window.navigation?.addEventListener('navigateerror', releaseAll);
    window.addEventListener('turbo:submit-end', (event) => release(event.target));

    window.addEventListener('ajax:send', (event) => {
        const button = pressedButtons.get(event.target);

        // Alpine Ajax marks the button it sends the form for. Without the mark, no button was pressed this time.
        if (!button?.hasAttribute('aria-disabled')) {
            return;
        }

        const stopWorking = startWorking(event.target);

        // Alpine Ajax gives the button back whatever happens, while ajax:sent is skipped when the connection fails.
        new MutationObserver((mutations, observer) => {
            if (!button.hasAttribute('aria-disabled')) {
                observer.disconnect();
                stopWorking();
            }
        }).observe(button, { attributeFilter: ['aria-disabled'] });
    });
};

export default formSubmission;
