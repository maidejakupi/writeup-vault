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

window.Alpine = Alpine;
Alpine.start();
