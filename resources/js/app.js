import Alpine from 'alpinejs';

Alpine.data('terminal', () => ({
    lines: [
        '$ nmap -sV 10.10.10.5',
        'PORT    STATE  SERVICE',
        '22/tcp  open   ssh',
        '80/tcp  open   http',
        '$ gobuster dir -u http://10.10.10.5',
        '/admin    (Status: 200)',
        '/backup   (Status: 403)',
        '$ cat /root/flag.txt',
        'THM{vault_is_open}',
    ],
    shown: [],
    current: '',

    init() {
        this.run();
    },

    async run() {
        const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        while (true) {
            this.shown = [];

            for (const line of this.lines) {
                if (line.startsWith('$')) {
                    // commands are typed letter by letter
                    this.current = '';
                    for (const char of line) {
                        this.current += char;
                        await sleep(45);
                    }
                    await sleep(300);
                    this.shown.push(this.current);
                    this.current = '';
                } else {
                    // output appears at once
                    this.shown.push(line);
                    await sleep(250);
                }
            }

            await sleep(3000);
        }
    },
}));

Alpine.data('palette', ({ pages, searchUrl }) => ({
    open: false,
    query: '',
    results: [],
    active: 0,
    pages,
    timer: null,

    // pages that match the text, followed by writeups from the server
    get items() {
        const q = this.query.toLowerCase();
        const matchedPages = this.pages.filter((page) => page.title.toLowerCase().includes(q));

        return [...matchedPages, ...this.results];
    },

    show() {
        this.open = true;
        this.query = '';
        this.results = [];
        this.active = 0;
        this.$nextTick(() => this.$refs.input.focus());
    },

    close() {
        this.open = false;
    },

    toggle() {
        this.open ? this.close() : this.show();
    },

    search() {
        this.active = 0;
        clearTimeout(this.timer);

        if (this.query.trim() === '') {
            this.results = [];
            return;
        }

        // wait 200ms after the last key, so we don't ask the server on every letter
        this.timer = setTimeout(async () => {
            try {
                const response = await fetch(`${searchUrl}?q=${encodeURIComponent(this.query)}`, {
                    headers: { Accept: 'application/json' },
                });
                this.results = await response.json();
            } catch (error) {
                this.results = [];
            }
        }, 200);
    },

    move(step) {
        if (this.items.length === 0) return;

        this.active = (this.active + step + this.items.length) % this.items.length;
    },

    go() {
        const item = this.items[this.active];

        if (item) {
            window.location.href = item.url;
        }
    },
}));

Alpine.data('swipe', ({ deck, csrf, saved }) => ({
    deck,
    csrf,
    saved,
    index: 0,
    dx: 0,
    startX: 0,
    dragging: false,
    leaving: 0, // 1 = flying right (save), -1 = flying left (skip), 0 = not leaving
    threshold: 110,

    get done() {
        return this.index >= this.deck.length;
    },

    // the top card and the one behind it, reversed so the top card is drawn last
    get visible() {
        return this.deck
            .slice(this.index, this.index + 2)
            .map((card, depth) => ({ card, depth }))
            .reverse();
    },

    get saveOpacity() {
        return Math.min(Math.max(this.dx / this.threshold, 0), 1);
    },

    get skipOpacity() {
        return Math.min(Math.max(-this.dx / this.threshold, 0), 1);
    },

    cardStyle(depth) {
        if (depth !== 0) {
            return 'transform: scale(.95) translateY(14px); transition: transform .25s ease; z-index: 10;';
        }

        if (this.leaving !== 0) {
            return `transform: translateX(${this.leaving * 700}px) rotate(${this.leaving * 25}deg); opacity: 0; transition: transform .3s ease, opacity .3s ease; z-index: 20;`;
        }

        const transition = this.dragging ? 'none' : 'transform .25s ease';

        return `transform: translateX(${this.dx}px) rotate(${this.dx / 20}deg); transition: ${transition}; z-index: 20;`;
    },

    // pointer events work for both mouse and touch
    start(event) {
        if (this.leaving !== 0) return;

        this.dragging = true;
        this.startX = event.clientX;
        event.currentTarget.setPointerCapture(event.pointerId);
    },

    move(event) {
        if (this.dragging) {
            this.dx = event.clientX - this.startX;
        }
    },

    end() {
        if (!this.dragging) return;

        this.dragging = false;

        if (this.dx > this.threshold) {
            this.decide(true);
        } else if (this.dx < -this.threshold) {
            this.decide(false);
        } else {
            this.dx = 0; // not far enough: snap back
        }
    },

    key(event, save) {
        // don't swipe while the user is typing (for example in the Ctrl+K search box)
        if (event.target.matches('input, textarea, select')) return;

        this.decide(save);
    },

    decide(save) {
        if (this.done || this.leaving !== 0) return;

        const card = this.deck[this.index];
        this.leaving = save ? 1 : -1;

        if (save) {
            this.saved++;
            this.persist(card);
        }

        // wait for the fly-away animation, then show the next card
        setTimeout(() => {
            this.index++;
            this.dx = 0;
            this.leaving = 0;
        }, 300);
    },

    async persist(card) {
        try {
            const response = await fetch(card.bookmark_url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrf,
                    Accept: 'application/json',
                },
            });

            if (!response.ok) {
                this.saved--;
            }
        } catch (error) {
            this.saved--;
        }
    },
}));
Alpine.data('boot', (stats) => ({
    lines: [
        { text: 'booting vault', status: 'OK' },
        { text: 'mounting /writeups', status: 'OK' },
        { text: `loading ${stats.writeups} writeups`, status: 'OK' },
        { text: `${stats.authors} hackers registered`, status: 'OK' },
        { text: 'access level', status: 'GUEST' },
    ],
    shown: [],
    ready: false,

    init() {
        this.run();
    },

    async run() {
        const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        // skip the animation for people who already saw it, or who prefer less motion
        let seen = false;
        try {
            seen = sessionStorage.getItem('vault-booted') === '1';
        } catch (error) {
            seen = false;
        }

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (seen || reduced) {
            this.shown = [...this.lines];
            this.ready = true;
            return;
        }

        for (const line of this.lines) {
            this.shown.push(line);
            await sleep(380);
        }

        await sleep(500);
        this.ready = true;

        try {
            sessionStorage.setItem('vault-booted', '1');
        } catch (error) {
            // storage can be blocked, that's fine
        }
    },
}));
Alpine.data('typer', (lines) => ({
    lines,
    shown: [],
    current: '',
    done: false,

    init() {
        this.run();
    },

    async run() {
        const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.shown = [...this.lines];
            this.done = true;
            return;
        }

        for (const line of this.lines) {
            if (line.startsWith('$')) {
                // commands are typed letter by letter
                this.current = '';
                for (const char of line) {
                    this.current += char;
                    await sleep(40);
                }
                await sleep(250);
                this.shown.push(this.current);
                this.current = '';
            } else {
                await sleep(300);
                this.shown.push(line);
            }
        }

        this.done = true;
    },
}));
window.Alpine = Alpine;
Alpine.start();
