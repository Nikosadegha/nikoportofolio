<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Niko Cahyana — Web Designer, Web Developer & System Analyst. Portfolio profesional dengan proyek nyata.">
    <title>Niko Cahyana | Web Design · Programming · System Analyst</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@300;400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           VARIABLES & BASE
           ============================================ */
        :root {
            --bg-primary: #0a0e1a;
            --bg-secondary: #111827;
            --bg-card: #161d35;
            --bg-card-hover: #1e2748;
            --accent-cyan: #22d3ee;
            --accent-cyan-dim: rgba(34, 211, 238, 0.15);
            --accent-violet: #a78bfa;
            --accent-violet-dim: rgba(167, 139, 250, 0.12);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: rgba(34, 211, 238, 0.12);
            --glow-cyan: 0 0 30px rgba(34, 211, 238, 0.25);
            --glow-violet: 0 0 30px rgba(167, 139, 250, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Exo 2', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .font-mono {
            font-family: 'Share Tech Mono', monospace;
        }

        /* ============================================
           CANVAS BACKGROUND (Neural Grid)
           ============================================ */
        #bgCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* ============================================
           NAVBAR
           ============================================ */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1.25rem 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(10, 14, 26, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
        }

        .nav-link {
            position: relative;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            transition: color 0.3s ease;
            padding-bottom: 4px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--accent-cyan);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent-cyan);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active {
            color: var(--accent-cyan);
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 14, 26, 0.97);
            backdrop-filter: blur(20px);
            z-index: 99;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2rem;
        }

        .mobile-menu.open {
            display: flex;
        }

        .mobile-menu a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 1.25rem;
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .mobile-menu a:hover {
            color: var(--accent-cyan);
            transform: scale(1.05);
        }

        /* ============================================
           HERO SECTION
           ============================================ */
        .hero {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 6rem 1.5rem 3rem;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 999px;
            background: var(--accent-cyan-dim);
            margin-bottom: 2rem;
            opacity: 0;
            animation: fadeSlideDown 0.7s ease 0.2s forwards;
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent-cyan);
            animation: pulse-dot 2s infinite;
        }

        .hero-badge span {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.75rem;
            color: var(--accent-cyan);
            letter-spacing: 0.1em;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .hero-title {
            font-size: clamp(2.5rem, 7vw, 5.5rem);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            opacity: 0;
            animation: fadeSlideDown 0.8s ease 0.4s forwards;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-violet));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            margin-top: 1.5rem;
            max-width: 580px;
            color: var(--text-secondary);
            font-size: 1.05rem;
            font-weight: 300;
            line-height: 1.8;
            opacity: 0;
            animation: fadeSlideDown 0.8s ease 0.6s forwards;
        }

        .hero-roles {
            margin-top: 2rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.75rem;
            opacity: 0;
            animation: fadeSlideDown 0.8s ease 0.75s forwards;
        }

        .role-tag {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.78rem;
            padding: 0.4rem 1rem;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            background: var(--bg-card);
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        .role-tag:hover {
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
            background: var(--accent-cyan-dim);
            box-shadow: var(--glow-cyan);
        }

        .hero-cta {
            margin-top: 2.75rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            opacity: 0;
            animation: fadeSlideDown 0.8s ease 0.9s forwards;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.75rem;
            background: linear-gradient(135deg, var(--accent-cyan), #06b6d4);
            color: var(--bg-primary);
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            box-shadow: var(--glow-cyan);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(34, 211, 238, 0.4);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1.75rem;
            background: transparent;
            color: var(--text-primary);
            font-weight: 500;
            font-size: 0.85rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            text-decoration: none;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            border-color: var(--accent-violet);
            color: var(--accent-violet);
            background: var(--accent-violet-dim);
            box-shadow: var(--glow-violet);
            transform: translateY(-2px);
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            opacity: 0;
            animation: fadeIn 1s ease 1.5s forwards;
        }

        .scroll-indicator span {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.65rem;
            color: var(--text-muted);
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .scroll-line {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, var(--accent-cyan), transparent);
            animation: scrollPulse 2s infinite;
        }

        @keyframes scrollPulse {
            0% { opacity: 1; transform: scaleY(0.5); }
            50% { opacity: 0.5; transform: scaleY(1); }
            100% { opacity: 1; transform: scaleY(0.5); }
        }

        /* ============================================
           SECTION COMMONS
           ============================================ */
        .section {
            position: relative;
            z-index: 1;
            padding: 6rem 1.5rem;
        }

        .section-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 3.5rem;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .section-label .line {
            width: 28px;
            height: 2px;
            background: var(--accent-cyan);
            border-radius: 1px;
        }

        .section-label span {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.72rem;
            color: var(--accent-cyan);
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.6rem);
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .section-title .highlight {
            background: linear-gradient(135deg, var(--accent-cyan), var(--accent-violet));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Reveal animation */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ============================================
           ABOUT SECTION
           ============================================ */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
        }

        .about-visual {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .about-frame {
            position: relative;
            width: 280px;
            height: 280px;
        }

        .about-frame-border {
            position: absolute;
            inset: 0;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            background: var(--bg-card);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .about-frame-accent {
            position: absolute;
            top: -12px;
            right: -12px;
            width: 80px;
            height: 80px;
            border: 2px solid var(--accent-cyan);
            border-radius: 12px;
            opacity: 0.4;
        }

        .about-frame-accent-2 {
            position: absolute;
            bottom: -10px;
            left: -10px;
            width: 60px;
            height: 60px;
            border: 2px solid var(--accent-violet);
            border-radius: 10px;
            opacity: 0.35;
        }

        .about-avatar-placeholder {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-cyan-dim), var(--accent-violet-dim));
            border: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .about-avatar-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .about-avatar-placeholder svg {
            width: 72px;
            height: 72px;
            color: var(--text-muted);
        }

        .about-avatar-link {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-decoration: none;
        }

        .about-avatar {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .about-info p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.9;
            margin-bottom: 1rem;
        }

        .about-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .stat-item .stat-number {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--accent-cyan);
            font-family: 'Share Tech Mono', monospace;
        }

        .stat-item .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 0.15rem;
        }

        /* ============================================
           SKILLS SECTION
           ============================================ */
        .skills-bg {
            background: linear-gradient(180deg, var(--bg-primary) 0%, var(--bg-secondary) 50%, var(--bg-primary) 100%);
        }

        .skills-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
        }

        @media (max-width: 900px) {
            .skills-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 540px) {
            .skills-grid {
                grid-template-columns: 1fr;
            }
        }

        .skill-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 1.75rem;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .skill-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-cyan), var(--accent-violet));
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .skill-card:hover {
            border-color: rgba(34, 211, 238, 0.3);
            background: var(--bg-card-hover);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }

        .skill-card:hover::before {
            opacity: 1;
        }

        .skill-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }

        .icon-cyan { background: var(--accent-cyan-dim); }
        .icon-violet { background: var(--accent-violet-dim); }
        .icon-mixed { background: linear-gradient(135deg, var(--accent-cyan-dim), var(--accent-violet-dim)); }

        .skill-card h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .skill-card p {
            font-size: 0.78rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .skill-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .skill-tag {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.68rem;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            background: rgba(30, 39, 72, 0.8);
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            letter-spacing: 0.03em;
        }

        /* ============================================
           PROJECTS SECTION
           ============================================ */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        @media (max-width: 700px) {
            .projects-grid {
                grid-template-columns: 1fr;
            }
        }

        .project-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
        }

        .project-card:hover {
            border-color: rgba(34, 211, 238, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.35);
        }

        .project-link-visual {
            display: block;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .project-link-visual:hover {
            transform: scale(1.02);
        }

        .project-visual {
            height: 180px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .project-visual-1 { background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); }
        .project-visual-2 { background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460); }
        .project-visual-3 { background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77); }
        .project-visual-4 { background: linear-gradient(135deg, #1a0533, #2d1b69, #11998e); }

        .project-visual-icon {
            font-size: 2.5rem;
            opacity: 0.6;
        }

        .project-number {
            position: absolute;
            top: 1rem;
            left: 1.25rem;
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.7rem;
            color: var(--accent-cyan);
            opacity: 0.7;
            letter-spacing: 0.1em;
        }

        .project-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .project-card h4 {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.4rem;
        }

        .project-role {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.7rem;
            color: var(--accent-violet);
            letter-spacing: 0.08em;
            margin-bottom: 0.6rem;
        }

        .project-card p {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 1rem;
            flex: 1;
        }

        .project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }

        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
        }

        .project-tag {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.65rem;
            padding: 0.2rem 0.55rem;
            border-radius: 4px;
            background: var(--accent-cyan-dim);
            color: var(--accent-cyan);
            letter-spacing: 0.03em;
        }

        .project-link {
            color: var(--text-muted);
            transition: color 0.3s ease, transform 0.3s ease;
            text-decoration: none;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            white-space: nowrap;
        }

        .project-link:hover {
            color: var(--accent-cyan);
            transform: translateX(3px);
        }

        /* ============================================
           CV / RESUME SECTION
           ============================================ */
        .cv-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        @media (max-width: 768px) {
            .cv-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        .cv-column h3 {
            font-size: 0.72rem;
            font-family: 'Share Tech Mono', monospace;
            color: var(--accent-cyan);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cv-column h3 .line {
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .cv-item {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 1px solid var(--border-color);
        }

        .cv-item::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 0.55rem;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--accent-cyan);
            border: 2px solid var(--bg-primary);
            box-shadow: 0 0 8px rgba(34, 211, 238, 0.4);
        }

        .cv-item-date {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.68rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            margin-bottom: 0.2rem;
        }

        .cv-item h4 {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.15rem;
        }

        .cv-item .cv-item-sub {
            font-size: 0.78rem;
            color: var(--accent-violet);
            margin-bottom: 0.3rem;
        }

        .cv-item p {
            font-size: 0.77rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .cv-download {
            margin-top: 2.5rem;
            display: flex;
            justify-content: center;
        }

        /* ============================================
           CONTACT SECTION
           ============================================ */
        /* Info horizontal row */
        .contact-info-list {
            display: flex;
            flex-direction: row;
            justify-content: center;
            gap: 2.5rem;
            flex-wrap: wrap;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateY(-2px);
        }

        .contact-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .contact-item:hover .contact-icon-box {
            border-color: var(--accent-cyan);
            background: var(--accent-cyan-dim);
            box-shadow: var(--glow-cyan);
        }

        .contact-icon-box svg {
            width: 18px;
            height: 18px;
            color: var(--accent-cyan);
        }

        .contact-item-text .contact-label {
            font-size: 0.68rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-family: 'Share Tech Mono', monospace;
        }

        .contact-item-text .contact-value {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .contact-item-text a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .contact-item-text a:hover {
            color: var(--accent-cyan);
        }

        /* Social centered */
        .contact-social {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 2.5rem;
        }

        .social-btn {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--text-muted);
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            border-color: var(--accent-cyan);
            color: var(--accent-cyan);
            background: var(--accent-cyan-dim);
            transform: translateY(-3px);
            box-shadow: var(--glow-cyan);
        }

        .social-btn svg {
            width: 18px;
            height: 18px;
        }

        /* Responsive: info stacks on small screens */
        @media (max-width: 600px) {
            .contact-info-list {
                flex-direction: column;
                align-items: center;
                gap: 1.25rem;
            }
        }

        /* ============================================
           FOOTER
           ============================================ */
        .footer {
            position: relative;
            z-index: 1;
            padding: 2.5rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .footer-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-left {
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .footer-left .footer-name {
            color: var(--accent-cyan);
            font-weight: 600;
        }

        .footer-right {
            font-family: 'Share Tech Mono', monospace;
            font-size: 0.68rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeSlideDown {
            from { opacity: 0; transform: translateY(-18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* ============================================
           SCROLLBAR
           ============================================ */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-cyan);
        }

        /* ============================================
           RESPONSIVE TWEAKS
           ============================================ */
        @media (max-width: 480px) {
            .section { padding: 4rem 1.25rem; }
            .hero { padding: 5rem 1.25rem 3rem; }
            .about-frame { width: 220px; height: 220px; }
            .project-visual { height: 140px; }
            .hero-cta { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>

<!-- ============ NEURAL NETWORK CANVAS ============ -->
<canvas id="bgCanvas"></canvas>

<!-- ============ NAVBAR ============ -->
<nav class="navbar" id="navbar">
    <div style="max-width:1100px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; padding:0 1.5rem;">
        <a href="#home" style="text-decoration:none;">
            <span class="font-mono" style="font-size:0.9rem; color:var(--accent-cyan); font-weight:600; letter-spacing:0.05em;">NC<span style="color:var(--text-muted);">/</span><span style="color:var(--accent-violet);">DEV</span></span>
        </a>
        <div class="desktop-nav" style="display:flex; gap:2rem;">
            <a href="#home" class="nav-link active">Home</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#skills" class="nav-link">Skills</a>
            <a href="#projects" class="nav-link">Projects</a>
            <a href="#cv" class="nav-link">CV</a>
            <a href="#contact" class="nav-link">Contact</a>
        </div>
        <!-- Mobile hamburger -->
        <button id="hamburgerBtn" style="display:none; background:none; border:none; cursor:pointer; padding:0.5rem; flex-direction:column; gap:5px;" aria-label="Menu">
            <span style="width:22px; height:2px; background:var(--text-secondary); border-radius:1px; transition:all 0.3s;"></span>
            <span style="width:22px; height:2px; background:var(--text-secondary); border-radius:1px; transition:all 0.3s;"></span>
            <span style="width:22px; height:2px; background:var(--text-secondary); border-radius:1px; transition:all 0.3s;"></span>
        </button>
    </div>
</nav>

<!-- ============ MOBILE MENU ============ -->
<div class="mobile-menu" id="mobileMenu">
    <button id="closeMenuBtn" style="position:absolute; top:1.5rem; right:1.5rem; background:none; border:none; color:var(--text-secondary); font-size:1.5rem; cursor:pointer;">✕</button>
    <a href="#home">Home</a>
    <a href="#about">About</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
    <a href="#cv">CV</a>
    <a href="#contact">Contact</a>
</div>

<!-- ============ HERO ============ -->
<section class="hero" id="home">
    <div class="hero-badge">
        <span class="dot"></span>
        <span>Available for work</span>
    </div>
    <h1 class="hero-title">
        Hi, I'm <span class="highlight">Niko Cahyana</span>
    </h1>
    <p class="hero-subtitle">
        Fresh Graduate Sistem Informasi yang berfokus pada pembuatan solusi digital yang cerdas, efisien, dan berdampak nyata — dari desain hingga sistem.
    </p>
    <div class="hero-roles">
        <span class="role-tag">⟡ Web Designer</span>
        <span class="role-tag">⟡ Web Developer</span>
        <span class="role-tag">⟡ System Analyst</span>
    </div>
    <div class="hero-cta">
        <a href="#projects" class="btn-primary">
            Lihat Proyek
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="#cv" class="btn-outline">
            Lihat CV
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        </a>
    </div>
    <div class="scroll-indicator">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="section" id="about">
    <div class="section-inner">
        <div class="about-grid">
            <!-- Visual -->
            <div class="about-visual reveal">
                <div class="about-frame">
                    <div class="about-frame-border">
                        <div class="about-avatar-placeholder">
                            <a href="" class="about-avatar-link">
                                <img src="{{ asset('img/niko.JPG') }}" alt="Niko Cahyana" class="about-avatar">
                            </a>
                        </div>
                    </div>
                    <div class="about-frame-accent"></div>
                    <div class="about-frame-accent-2"></div>
                </div>
            </div>
            <!-- Info -->
            <div class="about-info reveal">
                <div class="section-header">
                    <div class="section-label"><span class="line"></span><span>About Me</span></div>
                    <h2 class="section-title">Membangun solusi<br><span class="highlight">yang bermakna</span></h2>
                </div>
                <p>
                    Fresh Graduate Sistem Informasi yang memiliki passion dalam menciptakan pengalaman digital yang intuitif dan berdampak. Dengan kombinasi kemampuan di desain, pengembangan, dan analisis sistem, saya berusaha menjembatani kebutuhan bisnis dengan solusi teknologi yang tepat.
                </p>
                <p>
                    Saya percaya bahwa teknologi yang baik adalah yang dapat digunakan oleh siapa saja. Setiap proyek adalah kesempatan untuk belajar, berinovasi, dan menciptakan sesuatu yang benar-benar berguna.
                </p>
                <div class="about-stats">
                    <div class="stat-item">
                        <div class="stat-number">3+</div>
                        <div class="stat-label">Proyek Nyata</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5+</div>
                        <div class="stat-label">Teknologi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">SI</div>
                        <div class="stat-label">Jurusan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ SKILLS ============ -->
<section class="section skills-bg" id="skills">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-label"><span class="line"></span><span>Capabilities</span></div>
            <h2 class="section-title">Keahlian & <span class="highlight">Teknologi</span></h2>
        </div>
        <div class="skills-grid">
            <!-- Web Design -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-cyan">🎨</div>
                <h4>Web Design</h4>
                <p>Menciptakan antarmuka yang elegan, responsif, dan user-friendly dengan pendekatan user-centered design.</p>
                <div class="skill-tags">
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">UI/UX</span>
                    <span class="skill-tag">Tailwind CSS</span>
                    <span class="skill-tag">Responsive</span>
                    <span class="skill-tag">Prototyping</span>
                </div>
            </div>
            <!-- Web Programming -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-violet">💻</div>
                <h4>Web Programming</h4>
                <p>Mengembangkan aplikasi web full-stack dengan arsitektur yang scalable dan maintainable.</p>
                <div class="skill-tags">
                    <span class="skill-tag">PHP</span>
                    <span class="skill-tag">Laravel</span>
                    <span class="skill-tag">JavaScript</span>
                    <span class="skill-tag">MySQL</span>
                </div>
            </div>
            <!-- System Analyst -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-mixed">📊</div>
                <h4>System Analyst</h4>
                <p>Menganalisis kebutuhan bisnis dan merancang sistem yang efektif untuk memecahkan masalah nyata.</p>
                <div class="skill-tags">
                    <span class="skill-tag">Requirements</span>
                    <span class="skill-tag">UML</span>
                    <span class="skill-tag">DFD</span>
                    <span class="skill-tag">ERD</span>
                </div>
            </div>
            <!-- Database -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-cyan">🗄️</div>
                <h4>Database Management</h4>
                <p>Merancang dan mengelola database yang efisien dengan struktur data yang optimal.</p>
                <div class="skill-tags">
                    <span class="skill-tag">MySQL</span>
                </div>
            </div>
            <!-- DevTools -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-violet">⚙️</div>
                <h4>Development Tools</h4>
                <p>Profisien dalam menggunakan berbagai tools untuk efisiensi workflow pengembangan.</p>
                <div class="skill-tags">
                    <span class="skill-tag">Git Hub</span>
                    <span class="skill-tag">VS Code</span>
                    <span class="skill-tag">Composer</span>
                    <span class="skill-tag">NPM</span>
                    <span class="skill-tag">Laravel CLI</span>
                </div>
            </div>
            <!-- Frontend -->
            <div class="skill-card reveal">
                <div class="skill-card-icon icon-mixed">🌐</div>
                <h4>Frontend Development</h4>
                <p>Membangun antarmuka yang interaktif dan responsif dengan teknologi terkini.</p>
                <div class="skill-tags">
                    <span class="skill-tag">HTML5</span>
                    <span class="skill-tag">CSS3</span>
                    <span class="skill-tag">JavaScript</span>
                    <span class="skill-tag">Tailwind</span>
                    <span class="skill-tag">Bootstrap</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ PROJECTS ============ -->
<section class="section" id="projects">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-label"><span class="line"></span><span>Portfolio</span></div>
            <h2 class="section-title">Proyek <span class="highlight">Nyata</span></h2>
        </div>
        <div class="projects-grid">
            <!-- Project 1 -->
            <div class="project-card reveal">
                <a href="#project-1" class="project-link-visual">
                     <img src="{{ asset('img/image.png') }}" alt="Project 1 Image" style="width:100%; height:180px; object-fit:cover;">
                </a>
                <div class="project-body">
                    <h4>Platform E-Commerce</h4>
                    <div class="project-role">Peran: Full-Stack Developer</div>
                    <p>Sistem e-commerce lengkap dengan fitur manajemen produk, keranjang belanja, payment gateway integrasi, dan dashboard admin yang informatif.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="project-tag">Laravel</span>
                            <span class="project-tag">PHP</span>
                            <span class="project-tag">MySQL</span>
                        </div>
                        <a href="#" class="project-link">Detail →</a>
                    </div>
                </div>
            </div>
            <!-- Project 2 -->
            <div class="project-card reveal">
                <a href="#project-2" class="project-link-visual">
                    <img src="{{ asset('img/projek2.png') }}" alt="Project 1 Image" style="width:100%; height:180px; object-fit:cover;">
                </a>
                <div class="project-body">
                    <h4>Sistem Absensi Sederhana</h4>
                    <div class="project-role">Peran: Full Stack Web Developer (Project Based)</div>
                    <p>Aplikasi manajemen absensi dengan fitur pencatatan kehadiran, laporan harian.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="project-tag">Laravel</span>
                            <span class="project-tag">PHP</span>
                            <span class="project-tag">Tailwind</span>
                            <span class="project-tag">AI Tools</span>
                        </div>
                        <a href="#" class="project-link">Detail →</a>
                    </div>
                </div>
            </div>
            <!-- Project 3 -->
            <div class="project-card reveal">
                <a href="#project-3" class="project-link-visual">
                    <img src="{{ asset('img/projek3.png') }}" alt="Project 1 Image" style="width:100%; height:180px; object-fit:cover;">
                </a>
                <div class="project-body">
                    <h4>Booking Hotel (UI Design)</h4>
                    <div class="project-role">Peran: Analyst & Designer</div>
                    <p>Desain UI untuk sistem booking hotel dengan antarmuka yang intuitif dan ramah pengguna.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="project-tag">Figma</span>
                        </div>
                        <a href="#" class="project-link">Detail →</a>
                    </div>
                </div>
            </div>
            <!-- Project 4 -->
            <!-- <div class="project-card reveal">
                <a href="#project-4" class="project-link-visual">
                    <img src="{{ asset('img/projek3.png') }}" alt="Project 1 Image" style="width:100%; height:180px; object-fit:cover;">
                </a>
                <div class="project-body">
                    <h4>Dashboard Analitik Data</h4>
                    <div class="project-role">Peran: Frontend Developer & UI Designer</div>
                    <p>Dashboard interaktif untuk visualisasi data bisnis dengan chart dinamis, filter canggih, dan export laporan otomatis.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="project-tag">Laravel</span>
                            <span class="project-tag">Chart.js</span>
                            <span class="project-tag">Tailwind</span>
                        </div>
                        <a href="#" class="project-link">Detail →</a>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- ============ CV / RESUME ============ -->
<section class="section skills-bg" id="cv">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-label"><span class="line"></span><span>Resume</span></div>
            <h2 class="section-title">Pengalaman &amp; <span class="highlight">Pendidikan</span></h2>
        </div>
        <div class="cv-container">
            <!-- Experience -->
            <!-- <div class="cv-column reveal">
                <h3>Experience <span class="line"></span></h3>
                <div class="cv-item">
                    <div class="cv-item-date">2024 – Sekarang</div>
                    <h4>Freelance Web Developer</h4>
                    <div class="cv-item-sub">Self-Employed</div>
                    <p>Mengerjakan proyek-proyek web development untuk berbagai klien, mulai dari e-commerce hingga sistem manajemen internal.</p>
                </div>
                <div class="cv-item">
                    <div class="cv-item-date">2023 – 2024</div>
                    <h4>Intern — Web Developer</h4>
                    <div class="cv-item-sub">Perusahaan Teknologi</div>
                    <p>Berpartisipasi dalam pengembangan fitur-fitur baru pada aplikasi web perusahaan menggunakan Laravel dan Tailwind CSS.</p>
                </div>
                <div class="cv-item">
                    <div class="cv-item-date">2022 – 2023</div>
                    <h4>Asisten Dosen — Sistem Informasi</h4>
                    <div class="cv-item-sub">Universitas</div>
                    <p>Membantu mahasiswa dalam praktikum pemrograman dan analisis sistem.</p>
                </div>
            </div> -->
            <!-- Education -->
            <div class="cv-column reveal">
                <h3>Education <span class="line"></span></h3>
                <div class="cv-item">
                    <div class="cv-item-date">2021 – 2025</div>
                    <h4>Universitas Kuningan</h4>
                    <div class="cv-item-sub">Sistem Informasi — Sarjana (S1)</div>
                    <p>Lulus dengan fokus pada pengembangan perangkat lunak dan analisis sistem. Skripsi mengenai pengembangan aplikasi berbasis web.</p>
                </div>  
                <div class="cv-item">
                    <div class="cv-item-date">2024</div>
                    <h4>Sertifikasi</h4>
                    <div class="cv-item-sub">HTML 5 Application Development</div>
                    <p>Mengikuti dan menyelesaikan tes HTML 5 sebagai bagian dari penguatan kompetensi dasar web development serta memperoleh sertifikat.</p>
                </div>
                <div class="cv-item">
                    <div class="cv-item-date">2023</div>
                    <h4>Studi Independent</h4>
                    <div class="cv-item-sub">Full-Stack Web Development</div>
                    <p>Penyelesaian program studi Independent dalam pengembangan aplikasi menggunakan bahasa Python dan flask.</p>
                </div>
            </div>
        </div>
        <!-- Download CV Button -->
        <!-- <div class="cv-download reveal" style="margin-top:3rem;">
            <a href="#" class="btn-primary" style="padding:0.8rem 2rem; font-size:0.88rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download CV (PDF)
            </a>
        </div> -->
    </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="section" id="contact">
    <div class="section-inner">
        <div class="section-header reveal" style="text-align:center; max-width:560px; margin-left:auto; margin-right:auto;">
            <div class="section-label" style="justify-content:center;"><span class="line"></span><span>Contact</span></div>
            <h2 class="section-title">Mari <span class="highlight">Berkolaborasi</span></h2>
            <p style="color:var(--text-muted); font-size:0.88rem; margin-top:0.75rem;">Mari bekerja sama untuk mengembangkan solusi web dan sistem yang sederhana, fungsional, dan bermanfaat.</p>
        </div>
        <div class="contact-grid">
            <!-- Info Side -->
            <div class="reveal">
                <div class="contact-info-list">
                    <div class="contact-item">
                        <div class="contact-icon-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <div class="contact-label">Email</div>
                            <div class="contact-value"><a href="mailto:niko.cahyana@email.com">nikocahyana73@gmail.com</a></div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <div class="contact-label">Phone</div>
                            <div class="contact-value"><a href="tel:+628123456789">+62 852 8076 0326</a></div>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon-box">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div class="contact-item-text">
                            <div class="contact-label">Location</div>
                            <div class="contact-value">Kuningan, Jawa Barat</div>
                        </div>
                    </div>
                </div>
                <!-- Social -->
                <div class="contact-social">
                    <a href="#" class="social-btn" aria-label="GitHub">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/in/niko-cahyana-464547277/" class="social-btn" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" class="social-btn" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>
            <!-- Form Side -->
            <!-- <div class="contact-form reveal" role="form" aria-label="Contact form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" placeholder="Nama Anda">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" placeholder="email@example.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Subjek</label>
                        <input type="text" placeholder="Topik pesan Anda">
                    </div>
                    <div class="form-group">
                        <label>Telepon (opsional)</label>
                        <input type="text" placeholder="+62 812-...">
                    </div>
                </div>

                <div class="form-row full">
                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea placeholder="Ceritakan kebutuhan atau ide Anda..."></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary" style="font-size:0.88rem;">
                        Kirim Pesan
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    </button>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-left">© 2024 <span class="footer-name">Niko Cahyana</span></div>
        <div class="footer-right">Web Designer||Web Programmer||System Anlyst</div>
    </div>
</footer>

<!-- ============================================================
     JAVASCRIPT
     ============================================================ -->
<script>
// ============ NEURAL NETWORK CANVAS ============
(function() {
    const canvas = document.getElementById('bgCanvas');
    const ctx = canvas.getContext('2d');
    let particles = [];
    let animationId;

    function resize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function createParticles() {
        particles = [];
        const count = Math.floor((canvas.width * canvas.height) / 18000);
        for (let i = 0; i < count; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                vx: (Math.random() - 0.5) * 0.4,
                vy: (Math.random() - 0.5) * 0.4,
                radius: Math.random() * 1.5 + 0.5
            });
        }
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw connections
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 130) {
                    const alpha = (1 - dist / 130) * 0.15;
                    ctx.beginPath();
                    ctx.strokeStyle = `rgba(34, 211, 238, ${alpha})`;
                    ctx.lineWidth = 0.8;
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                }
            }
        }

        // Draw & move particles
        particles.forEach(p => {
            p.x += p.vx;
            p.y += p.vy;

            if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(34, 211, 238, 0.45)';
            ctx.fill();
        });
    }

    function animate() {
        draw();
        animationId = requestAnimationFrame(animate);
    }

    resize();
    createParticles();
    animate();

    window.addEventListener('resize', () => {
        resize();
        createParticles();
    });
})();

// ============ NAVBAR SCROLL ============
(function() {
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });
})();

// ============ MOBILE MENU ============
(function() {
    const hamburger = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeBtn = document.getElementById('closeMenuBtn');

    hamburger.addEventListener('click', () => mobileMenu.classList.add('open'));
    closeBtn.addEventListener('click', () => mobileMenu.classList.remove('open'));

    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => mobileMenu.classList.remove('open'));
    });
})();

// ============ SMOOTH SCROLL ============
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// ============ SCROLL REVEAL ============
(function() {
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 100);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    reveals.forEach(el => observer.observe(el));
})();

// ============ RESPONSIVE NAV TOGGLE ============
(function() {
    const desktopNav = document.querySelector('.desktop-nav');
    const hamburger = document.getElementById('hamburgerBtn');

    function checkBreakpoint() {
        if (window.innerWidth <= 700) {
            desktopNav.style.display = 'none';
            hamburger.style.display = 'flex';
        } else {
            desktopNav.style.display = 'flex';
            hamburger.style.display = 'none';
        }
    }

    checkBreakpoint();
    window.addEventListener('resize', checkBreakpoint);
})();
</script>
</body>
</html>