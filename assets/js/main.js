jQuery(document).ready(function ($) {
    // Navbar scroll effect
    $(window).scroll(function () {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('bg-dark shadow');
        } else {
            $('.navbar').removeClass('bg-dark shadow');
        }
    });

    // Particle Animation
    const canvas = document.getElementById('particles-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [];

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.vx = (Math.random() - 0.5) * 1;
                this.vy = (Math.random() - 0.5) * 1;
                this.size = Math.random() * 2;
                this.color = Math.random() > 0.5 ? 'rgba(59, 130, 246, 0.5)' : 'rgba(124, 58, 237, 0.5)';
            }

            update() {
                this.x += this.vx;
                this.y += this.vy;

                if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
            }

            draw() {
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            for (let i = 0; i < 50; i++) {
                particles.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            // Draw connections
            particles.forEach((a, index) => {
                particles.slice(index + 1).forEach(b => {
                    const dx = a.x - b.x;
                    const dy = a.y - b.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < 150) {
                        ctx.strokeStyle = `rgba(255, 255, 255, ${0.1 - distance / 1500})`;
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.stroke();
                    }
                });
            });
            requestAnimationFrame(animateParticles);
        }

        initParticles();
        animateParticles();
    }

    // Typewriter Effect
    const typeWriterElement = document.getElementById('typewriter-text');
    if (typeWriterElement) {
        const codeLines = [
            "<span style='color: #c678dd;'>import</span> <span style='color: #e06c75;'>mindsmart_ai</span> <span style='color: #c678dd;'>as</span> <span style='color: #e06c75;'>ma</span>",
            "<span style='color: #5c6370;'># Initializing Neural Network...</span>",
            "<span style='color: #61afef;'>class</span> <span style='color: #e5c07b;'>BusinessGrowth</span>:",
            "&nbsp;&nbsp;<span style='color: #c678dd;'>def</span> <span style='color: #61afef;'>__init__</span>(self):",
            "&nbsp;&nbsp;&nbsp;&nbsp;self.strategy = <span style='color: #98c379;'>'AI_DRIVEN'</span>",
            "&nbsp;&nbsp;&nbsp;&nbsp;self.roi = <span style='color: #d19a66;'>500%</span>",
            "",
            "<span style='color: #5c6370;'># Executing Smart Contract...</span>",
            "<span style='color: #e06c75;'>ma</span>.optimize_workflow(efficiency=<span style='color: #d19a66;'>100</span>)",
            "<span style='color: #98c379;'>'System Online. Ready to Scale.'</span>"
        ];

        let lineIndex = 0;

        function typeCode() {
            if (lineIndex < codeLines.length) {
                let fullLine = codeLines[lineIndex];

                // Direct render for HTML tags to avoid breaking colors
                // This is a simplified typewriter that writes line by line for complex HTML
                // Or character by character for plain text.
                // For this effect, line-by-line with a small delay looks cool for code blocks.

                typeWriterElement.innerHTML += fullLine + "<br>";
                lineIndex++;
                setTimeout(typeCode, 500); // Speed of typing code lines
            }
        }

        // Start typing after a short delay
        setTimeout(typeCode, 1000);
    }

    // Hero Heading Typewriter Effect
    const heroTwElement = document.getElementById('hero-typewriter');
    if (heroTwElement) {
        const phrases = ["Digital Systems", "AI Solutions", "Growth Engines", "Future Tech"];
        let phraseIndex = 0;
        let letterIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;

        function typeHero() {
            const currentPhrase = phrases[phraseIndex];

            if (isDeleting) {
                heroTwElement.textContent = currentPhrase.substring(0, letterIndex - 1);
                letterIndex--;
                typeSpeed = 50; // Faster deleting
            } else {
                heroTwElement.textContent = currentPhrase.substring(0, letterIndex + 1);
                letterIndex++;
                typeSpeed = 100; // Normal typing
            }

            if (!isDeleting && letterIndex === currentPhrase.length) {
                isDeleting = true;
                typeSpeed = 2000; // Pause at end
            } else if (isDeleting && letterIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                typeSpeed = 500; // Pause before typing next
            }

            setTimeout(typeHero, typeSpeed);
        }

        typeHero();
    }
});
