        .site-header {
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(16px);
            background: rgba(245, 247, 251, 0.92);
            border-bottom: 1px solid #e5e7eb;
        }

        .header-inner {
            width: min(1200px, 92%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 280px 1fr;
            align-items: center;
            gap: 24px;
            padding: 18px 0;
        }

        .brand {
            width: 280px;
            max-width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            color: inherit;
            text-decoration: none;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #1e232b 0%, #0f1419 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            color: #fff7ef;
            flex-shrink: 0;
        }

        .brand-mark svg {
            width: 24px;
            height: 24px;
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-kicker {
            display: block;
            margin-bottom: 4px;
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .brand-title {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.05;
        }

        .menu {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        .menu-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border-radius: 999px;
            border: 1px solid transparent;
            color: #6b7280;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.18s ease, border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease;
        }

        .menu-link:hover,
        .menu-link:focus-visible,
        .menu-link.is-active {
            color: #1f2937;
            border-color: rgba(239, 68, 68, 0.18);
            background: #ffffff;
            transform: translateY(-1px);
            outline: none;
        }

        @media (max-width: 900px) {
            .header-inner {
                grid-template-columns: 1fr;
            }

            .brand {
                width: auto;
            }

            .menu {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .menu {
                gap: 8px;
            }

            .menu-link {
                width: 100%;
            }
        }
