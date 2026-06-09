<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhavana Goparaju | Narrative & Systems Strategist | Filmmaker</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Deep Forest/Kanchipuram Green
                        siGreen: {
                            DEFAULT: '#2d4a22',
                            dark: '#1e3316',
                            light: '#3d6330',
                        },
                        // Terracotta / Earthy Clay Red
                        siClay: {
                            DEFAULT: '#c05c3d',
                            dark: '#a14629',
                            light: '#d47456',
                        },
                        // Soft Rice-Water / Banana Leaf Off-White
                        siBg: {
                            DEFAULT: '#fbf9f4',
                            dark: '#f4efe6',
                        },
                        // Deep Charcoal for readable typography
                        siCharcoal: '#222521',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body {
            background-color: #fbf9f4;
            /* siBg.DEFAULT */
            color: #222521;
            /* siCharcoal */
            overflow-x: hidden;
        }

        /* Premium custom scrollbar matching the theme */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f4efe6;
        }

        ::-webkit-scrollbar-thumb {
            background: #2d4a22;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #c05c3d;
        }

        /* Smooth GSAP pinning wrapper setup if needed later */
        #smooth-wrapper {
            overflow: hidden;
            width: 100%;
            height: 100%;
        }
    </style>
</head>

<body class="font-sans antialiased selection:bg-siGreen selection:text-white">

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main>
                <?php include dirname(__DIR__) . '/includes/layout/header.php'; ?>
                <?php include dirname(__DIR__) . '/includes/hero.php'; ?>
                <?php include dirname(__DIR__) . '/includes/portfolio.php'; ?>
                <?php include dirname(__DIR__) . '/includes/work.php'; ?>
                <?php include dirname(__DIR__) . '/includes/writing.php'; ?>
                <?php include dirname(__DIR__) . '/includes/mycelium-network.php'; ?>
                <?php include dirname(__DIR__) . '/includes/contact.php'; ?>
                <?php include dirname(__DIR__) . '/includes/layout/footer.php'; ?>
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        // Initialize Lucide SVG Icons instantly across all child files
        lucide.createIcons();

        // Initialize Animate On Scroll (AOS) with customized smooth timings
        AOS.init({
            duration: 1000, // global animation speed (1 second)
            once: true, // trigger animation only once when scrolling down
            offset: 120, // offset (in px) from the original trigger point
            delay: 100, // values from 0 to 3000, with step 50ms
        });

        // GSAP Premium Feel Native Smooth Scroll Fallback/Integration
        // Ensures smooth kinetic tracking across mobile and desktop browser windows
        document.addEventListener("DOMContentLoaded", function() {
            gsap.registerPlugin(ScrollTrigger);

            // Smooth scroll anchor link mitigation
            const links = document.querySelectorAll('a[href^="#"]');
            links.forEach(link => {
                link.addEventListener("click", function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute("href");
                    const targetElement = document.querySelector(targetId);

                    if (targetElement) {
                        gsap.to(window, {
                            duration: 1.2,
                            scrollTo: {
                                y: targetElement,
                                autoKill: true
                            },
                            ease: "power3.out"
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>