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

window.Alpine = Alpine;
Alpine.start();
