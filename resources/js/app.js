/**
 * Progressive enhancement only: every page works without JavaScript, and these
 * listeners just remove a click for the interactions that get tedious.
 */

document.documentElement.classList.add('js');

// Scroll progress: a fine gold thread that shows where you are in the story.
const progress = document.querySelector('[data-scroll-progress]');
if (progress) {
    let ticking = false;
    const updateProgress = () => {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const value = scrollable > 0 ? Math.min(window.scrollY / scrollable, 1) : 0;
        progress.style.setProperty('--scroll-progress', value.toFixed(4));
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateProgress);
        }
    }, { passive: true });
    updateProgress();
}

// Scroll reveal: final readable state is the fallback when JS or motion is off.
const revealTargets = document.querySelectorAll('[data-reveal]');
if (revealTargets.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealTargets.forEach((element, index) => {
        element.style.setProperty('--reveal-delay', `${Math.min(index % 6, 5) * 70}ms`);
        observer.observe(element);
    });
} else {
    revealTargets.forEach((element) => element.classList.add('is-visible'));
}

document.querySelectorAll('[data-back-to-top]').forEach((button) => {
    button.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Listing gallery: clicking a thumbnail swaps the large photo.
document.addEventListener('click', (event) => {
    const thumbnail = event.target.closest('[data-gallery-thumb]');

    if (!thumbnail) {
        return;
    }

    event.preventDefault();

    const gallery = thumbnail.closest('[data-gallery]');
    const target = thumbnail.dataset.galleryTarget;

    if (!gallery || !target) {
        return;
    }

    gallery.querySelectorAll('[data-gallery-image]').forEach((image) => {
        image.hidden = image.id !== target;
    });

    gallery.querySelectorAll('[data-gallery-thumb]').forEach((button) => {
        button.setAttribute('aria-current', button === thumbnail ? 'true' : 'false');
        button.classList.toggle('ring-accent-500', button === thumbnail);
        button.classList.toggle('ring-transparent', button !== thumbnail);
    });
});

// Sidebar filters are a GET form, so submitting applies them; this keeps the
// facet list from jumping when a checkbox is toggled and the user would rather
// pick several before applying.
document.querySelectorAll('[data-autosubmit]').forEach((input) => {
    input.addEventListener('change', () => input.form?.requestSubmit());
});

document.querySelectorAll('[data-home-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let timer;

    if (!track || slides.length < 2) {
        return;
    }

    const stop = () => {
        window.clearInterval(timer);
    };

    const currentSlideIndex = () => {
        const maxScrollLeft = track.scrollWidth - track.clientWidth;

        if (maxScrollLeft > 0 && track.scrollLeft >= maxScrollLeft - 1) {
            return slides.length - 1;
        }

        const trackLeft = track.getBoundingClientRect().left;

        return slides.reduce((closestIndex, slide, index) => {
            const currentLeft = slides[closestIndex].getBoundingClientRect().left - trackLeft + track.scrollLeft;
            const nextLeft = slide.getBoundingClientRect().left - trackLeft + track.scrollLeft;
            const currentDistance = Math.abs(currentLeft - track.scrollLeft);
            const nextDistance = Math.abs(nextLeft - track.scrollLeft);

            return nextDistance < currentDistance ? index : closestIndex;
        }, 0);
    };

    const slideOffset = (slide) => slide.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;

    const start = () => {
        stop();

        if (reducedMotion.matches || document.hidden || carousel.matches(':hover') || carousel.contains(document.activeElement)) {
            return;
        }

        timer = window.setInterval(() => {
            const nextSlide = slides[(currentSlideIndex() + 1) % slides.length];

            track.scrollTo({ left: slideOffset(nextSlide), behavior: 'smooth' });
        }, 4000);
    };

    const move = (direction) => {
        stop();
        const nextIndex = (currentSlideIndex() + direction + slides.length) % slides.length;

        track.scrollTo({ left: slideOffset(slides[nextIndex]), behavior: 'smooth' });
    };

    carousel.querySelector('[data-carousel-move="previous"]')?.addEventListener('click', () => move(-1));
    carousel.querySelector('[data-carousel-move="next"]')?.addEventListener('click', () => move(1));
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', (event) => {
        if (!carousel.contains(event.relatedTarget)) {
            start();
        }
    });
    track.addEventListener('pointerdown', stop);
    track.addEventListener('pointerup', () => window.setTimeout(start, 5000));
    track.addEventListener('pointercancel', start);
    document.addEventListener('visibilitychange', start);
    reducedMotion.addEventListener('change', start);
    start();
});

// SPARQL editor: Ctrl/Cmd + Enter runs the query without reaching for the mouse.
document.querySelectorAll('textarea[name="query"]').forEach((editor) => {
    editor.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && event.key === 'Enter') {
            event.preventDefault();
            editor.form?.requestSubmit();
        }
    });
});

const chatbot = document.querySelector('[data-chatbot]');
if (chatbot) {
    const panel = chatbot.querySelector('[data-chatbot-panel]');
    const toggle = chatbot.querySelector('[data-chatbot-toggle]');
    const close = chatbot.querySelector('[data-chatbot-close]');
    const form = chatbot.querySelector('[data-chatbot-form]');
    const input = chatbot.querySelector('[data-chatbot-input]');
    const send = chatbot.querySelector('[data-chatbot-send]');
    const messages = chatbot.querySelector('[data-chatbot-messages]');
    const suggestions = chatbot.querySelector('[data-chatbot-suggestions]');
    const placeholder = chatbot.dataset.placeholder || '';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const scrollToBottom = () => {
        requestAnimationFrame(() => {
            messages.scrollTop = messages.scrollHeight;
        });
    };

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

        if (open) {
            input.focus();
            scrollToBottom();
        }
    };

    const appendMessage = (role, text) => {
        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'ml-auto max-w-[85%] rounded-2xl rounded-br-sm bg-gradient-to-br from-sky-400 to-sky-100 px-3.5 py-2.5 text-sm text-sky-950 shadow-lux ring-1 ring-sky-400/40'
            : 'max-w-[85%] rounded-2xl rounded-bl-sm border border-sky-200/70 bg-white/70 px-3.5 py-2.5 text-sm leading-relaxed text-sky-800 shadow-sm';
        bubble.textContent = text;

        messages.append(bubble);
        scrollToBottom();

        return bubble;
    };

    const appendCars = (cars) => {
        const list = document.createElement('ul');
        list.className = 'space-y-2';

        cars.forEach((car) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = car.url;
            link.className = 'flex gap-3 rounded-xl border border-sky-200/70 bg-white/75 p-2 transition hover:border-sky-400 hover:bg-sky-100';

            const image = document.createElement('img');
            image.src = car.image || placeholder;
            image.alt = '';
            image.loading = 'lazy';
            image.className = 'h-16 w-20 shrink-0 rounded-lg bg-slate-100 object-cover';
            image.addEventListener('load', () => scrollToBottom());
            image.onerror = () => {
                image.src = placeholder;
            };

            const body = document.createElement('div');
            body.className = 'min-w-0';

            const title = document.createElement('p');
            title.className = 'truncate text-sm font-semibold text-sky-950';
            title.textContent = car.label;

            const summary = document.createElement('p');
            summary.className = 'mt-0.5 text-xs text-sky-700';
            summary.textContent = car.summary;

            const price = document.createElement('p');
            price.className = 'mt-1 text-sm font-bold text-sky-700 tabular-nums';
            price.textContent = car.price;

            body.append(title, summary, price);
            link.append(image, body);
            item.append(link);
            list.append(item);
        });

        messages.append(list);
        scrollToBottom();
    };

    const appendLink = (url, label) => {
        const link = document.createElement('a');
        link.href = url;
        link.textContent = label;
        link.className = 'inline-flex text-sm font-semibold text-sky-800 transition hover:text-sky-800';

        messages.append(link);
        scrollToBottom();
    };

    const renderSuggestions = (items) => {
        if (!Array.isArray(items)) {
            return;
        }

        suggestions.replaceChildren();

        items.slice(0, 5).forEach((text) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.chatbotSuggestion = text;
            button.className = 'chip-brand min-h-9 px-3 transition hover:border-sky-400 hover:bg-sky-100 hover:text-sky-900';
            button.textContent = text;
            suggestions.append(button);
        });
    };

    const ask = async (message) => {
        const text = message.trim();

        if (text === '') {
            return;
        }

        appendMessage('user', text);
        input.value = '';
        send.disabled = true;
        messages.setAttribute('aria-busy', 'true');

        const pending = appendMessage('bot', 'Mencari di katalog…');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    message: text,
                    context: {
                        page: `${window.location.pathname}${window.location.search}`,
                        car: chatbot.dataset.chatbotCar || '',
                    },
                }),
            });

            if (!response.ok) {
                throw new Error('Asisten tidak tersedia.');
            }

            const data = await response.json();
            pending.remove();

            appendMessage('bot', data.reply || 'Maaf, saya belum bisa menjawab itu.');
            appendCars(Array.isArray(data.cars) ? data.cars : []);

            if (data.url) {
                appendLink(data.url, 'Lihat semua di katalog');
            }

            renderSuggestions(data.suggestions);
        } catch (error) {
            pending.remove();
            appendMessage('bot', error.message || 'Asisten sedang tidak bisa dihubungi. Coba lagi sebentar.');
        } finally {
            send.disabled = false;
            messages.removeAttribute('aria-busy');
            input.focus();
        }
    };

    document.querySelectorAll('[data-chatbot-open]').forEach((opener) => {
        opener.addEventListener('click', () => {
            const message = opener.dataset.chatbotOpenMessage;

            setOpen(true);

            if (message) {
                input.value = message;
            }

            input.focus();
        });
    });

    toggle.addEventListener('click', () => setOpen(panel.hidden));

    close.addEventListener('click', () => {
        setOpen(false);
        toggle.focus();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        ask(input.value);
    });

    suggestions.addEventListener('click', (event) => {
        const button = event.target.closest('[data-chatbot-suggestion]');

        if (!button) {
            return;
        }

        ask(button.dataset.chatbotSuggestion || button.textContent || '');
    });
}
