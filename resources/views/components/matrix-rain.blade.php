<canvas id="matrix-rain" class="fixed inset-0 z-0 pointer-events-none opacity-20"></canvas>

<script>
    (function () {
        const canvas = document.getElementById('matrix-rain');
        const ctx = canvas.getContext('2d');
        const chars = '01ABCDEF{}<>/$#%'.split('');
        const size = 16;
        let drops = [];

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            drops = Array(Math.floor(canvas.width / size)).fill(1);
        }

        function draw() {
            // a faint dark layer on every frame makes the old letters fade out
            ctx.fillStyle = 'rgba(3, 7, 18, 0.08)';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = '#22c55e';
            ctx.font = size + 'px monospace';

            drops.forEach((y, i) => {
                const char = chars[Math.floor(Math.random() * chars.length)];
                ctx.fillText(char, i * size, y * size);

                if (y * size > canvas.height && Math.random() > 0.975) {
                    drops[i] = 0;
                }
                drops[i]++;
            });
        }

        resize();
        window.addEventListener('resize', resize);

        // respect users who turned off animations in their system
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setInterval(draw, 60);
        }
    })();
</script>
