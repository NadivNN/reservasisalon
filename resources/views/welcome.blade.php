<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/jpeg" href="{{ asset('ulan.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('ulan.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no">
    <title>Ulan Salon Jogja — Reservasi</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,400i,600,700,700i|plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />
    <style>
        :root {
            --m:       #641122;
            --m-dark:  #4a0d19;
            --m-mid:   #8a1a31;
            --m-light: #f5e8eb;
            --m-faint: #fdf8f9;
            --white:   #ffffff;
            --cream:   #fdfcfc;
            --dark:    #1a0a10;
            --gray:    #666;
            --border:  rgba(100,17,34,.12);
        }
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);color:var(--dark);overflow-x:hidden;-webkit-font-smoothing:antialiased;touch-action:pan-x pan-y;}
        h1,h2,h3{font-family:'Cormorant Garamond',serif}
        body::after{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.018'/%3E%3C/svg%3E");pointer-events:none;z-index:9999}
        .deco-blob{position:fixed;border-radius:50%;pointer-events:none;z-index:0}
        .deco-blob-1{width:700px;height:700px;background:radial-gradient(circle,rgba(100,17,34,.04),transparent 65%);top:-250px;left:-200px}
        .deco-blob-2{width:600px;height:600px;background:radial-gradient(circle,rgba(100,17,34,.03),transparent 65%);bottom:-200px;right:-150px}
        .page-wrapper{min-height:100vh;display:flex;flex-direction:column}

        /* HEADER */
        .site-header{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 2.5rem;position:sticky;top:0;z-index:100;background:rgba(255,255,255,.93);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--border)}
        .logo{display:flex;align-items:center;gap:.7rem;text-decoration:none!important;color:var(--m)!important}
        .logo-mark{width:48px;height:48px;flex-shrink:0;display:flex;align-items:center;justify-content:center}
        .logo-mark img{width:100%;height:100%;object-fit:contain;display:block}
        .logo-text{font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:700;color:var(--m);letter-spacing:.02em;line-height:1}
        .logo-text small{display:block;font-size:.75rem;letter-spacing:.2em;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;color:#999;text-transform:uppercase;margin-top:4px}

        main{flex:1;position:relative;z-index:1}
        .main-container{display:grid;grid-template-columns:1fr 1fr;max-width:1200px;margin:0 auto;padding:2.5rem 2.5rem 5rem;gap:3rem;align-items:start}

        /* HERO */
        .hero-panel{position:sticky;top:82px}
        .hero-badge{display:inline-flex;align-items:center;gap:.5rem;background:var(--m);color:white;font-size:.55rem;font-weight:800;letter-spacing:.3em;text-transform:uppercase;padding:.5rem 1.2rem;border-radius:100px;margin-bottom:1.4rem;animation:fadeDown .8s ease both}
        .hero-badge::before{content:'◆';font-size:.4rem;opacity:.7}
        .hero-headline{font-size:clamp(2.8rem,5vw,5.2rem);line-height:.93;font-weight:700;font-style:italic;color:var(--dark);margin-bottom:1.4rem;animation:fadeDown .8s .08s ease both}
        .hero-headline em{color:var(--m)}
        .hero-sub{font-size:.87rem;color:var(--gray);line-height:1.8;max-width:360px;margin-bottom:2.2rem;animation:fadeDown .8s .16s ease both}
        .ornament{display:flex;align-items:center;gap:1rem;margin-bottom:1.75rem;opacity:.4}
        .ornament::before,.ornament::after{content:'';flex:1;height:1px;background:var(--m)}
        .ornament span{font-size:.6rem;color:var(--m);letter-spacing:.3em;text-transform:uppercase;font-weight:700;white-space:nowrap}

        /* PRICEBOOK */
        .pricelist-label{font-size:.55rem;font-weight:800;letter-spacing:.35em;text-transform:uppercase;color:var(--m);margin-bottom:.875rem;display:flex;align-items:center;gap:.75rem}
        .pricelist-label::after{content:'';flex:1;height:1px;background:var(--border)}
        .pricebook{background:white;border-radius:1.75rem;border:1.5px solid var(--border);box-shadow:0 16px 48px rgba(100,17,34,.09),6px 6px 0 0 var(--m-light);overflow:hidden;position:relative;user-select:none}
        .pricebook::before{content:'';position:absolute;left:0;top:0;bottom:0;width:5px;background:linear-gradient(180deg,var(--m-mid),var(--m-dark));border-radius:4px 0 0 4px;z-index:2}
        .pricebook-header{display:flex;align-items:center;justify-content:space-between;padding:.85rem 1.4rem .85rem 1.6rem;background:var(--m);border-bottom:1px solid rgba(255,255,255,.12)}
        .pricebook-title{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;font-style:italic;color:white;display:flex;align-items:center;gap:.5rem}
        .pricebook-title::before{content:'◆';font-size:.5rem;opacity:.6}
        .pricebook-counter{font-size:.58rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,255,255,.6);background:rgba(255,255,255,.1);padding:.3rem .75rem;border-radius:100px}
        .pricebook-viewport{overflow:hidden;position:relative;}
        .pricebook-page{display:flex;flex-direction:column;gap:.65rem;position:absolute;inset:0;padding:1.25rem 1.4rem 1.25rem 1.6rem;transition:transform .42s cubic-bezier(.77,0,.18,1),opacity .38s ease;will-change:transform,opacity;transform:translateX(110%);opacity:0;pointer-events:none;}
        .pricebook-page.is-active{transform:translateX(0);opacity:1;pointer-events:auto;}
        .pricebook-page.is-passed{transform:translateX(-110%);opacity:0;pointer-events:none;}
        .service-card{display:flex;align-items:center;justify-content:space-between;padding:.875rem 1.1rem;background:var(--m-faint);border-radius:1rem;border:1.5px solid var(--border);transition:all .25s ease;position:relative;overflow:hidden}
        .service-card::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--m);transform:scaleY(0);transition:transform .3s ease;transform-origin:bottom}
        .service-card:hover{border-color:rgba(100,17,34,.2);background:white;box-shadow:0 4px 18px rgba(100,17,34,.07)}
        .service-card:hover::before{transform:scaleY(1)}
        .service-info{position:relative;z-index:1}
        .service-name{font-family:'Cormorant Garamond',serif;font-size:1.05rem;font-weight:600;color:var(--dark);display:block;margin-bottom:.1rem}
        .service-duration{font-size:.58rem;color:#bbb;letter-spacing:.1em;text-transform:uppercase}
        .service-price{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--m);white-space:nowrap;position:relative;z-index:1}
        .pricebook-nav{display:flex;align-items:center;justify-content:space-between;padding:.8rem 1.4rem .9rem 1.6rem;border-top:1px solid var(--border);background:var(--m-faint)}
        .pricebook-dots{display:flex;gap:.45rem;align-items:center}
        .pricebook-dot{width:7px;height:7px;border-radius:50%;background:var(--border);border:none;cursor:pointer;padding:0;transition:all .25s ease}
        .pricebook-dot.active{background:var(--m);transform:scale(1.3)}
        .pricebook-arrows{display:flex;gap:.5rem}
        .pricebook-btn{width:36px;height:36px;border-radius:50%;border:1.5px solid var(--border);background:white;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--m);transition:all .25s cubic-bezier(.34,1.56,.64,1);line-height:1}
        .pricebook-btn:hover:not(:disabled){background:var(--m);border-color:var(--m);color:white;transform:scale(1.08)}
        .pricebook-btn:disabled{opacity:.3;cursor:not-allowed}
        .page-label{font-size:.6rem;font-weight:700;letter-spacing:.1em;color:#bbb}

        /* QUOTE */
        .quote-block{margin-top:1.75rem;padding:1.5rem 1.75rem;background:var(--m);border-radius:1.75rem;position:relative;overflow:hidden}
        .quote-block::before{content:'"';position:absolute;top:-2rem;left:.5rem;font-size:8rem;font-family:'Cormorant Garamond',serif;color:rgba(255,255,255,.08);line-height:1;pointer-events:none}
        .quote-block::after{content:'';position:absolute;bottom:-30px;right:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04)}
        .quote-text{font-family:'Cormorant Garamond',serif;font-size:1.05rem;font-style:italic;color:white;line-height:1.7;position:relative;z-index:1}
        .quote-author{font-size:.56rem;letter-spacing:.25em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-top:.75rem;position:relative;z-index:1}

        /* FORM PANEL */
        .form-panel{background:white;border-radius:2.5rem;overflow:hidden;box-shadow:0 40px 100px rgba(100,17,34,.08),0 0 0 1px var(--border);animation:fadeUp .8s .1s ease both;position:relative}
        .form-panel::after{content:'';position:absolute;top:-60px;right:-60px;width:200px;height:200px;background:radial-gradient(circle,var(--m-light),transparent 70%);pointer-events:none;opacity:.5}
        .ticker-wrap{background:var(--m);overflow:hidden;padding:.7rem 0}
        .ticker{display:flex;gap:3rem;white-space:nowrap;animation:tickerAnim 20s linear infinite}
        .ticker span{font-size:.56rem;font-weight:800;letter-spacing:.35em;text-transform:uppercase;color:rgba(255,255,255,.8);flex-shrink:0}
        .ticker span::before{content:'◆ ';color:rgba(255,255,255,.35);font-size:.45rem}
        @keyframes tickerAnim{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
        .form-inner{padding:2.5rem}
        .form-eyebrow{font-size:.55rem;font-weight:800;letter-spacing:.35em;text-transform:uppercase;color:var(--m);display:flex;align-items:center;gap:.75rem;margin-bottom:.875rem}
        .form-eyebrow::before{content:'';width:2rem;height:2px;background:var(--m)}
        .form-title{font-size:clamp(1.9rem,2.5vw,2.7rem);font-weight:700;font-style:italic;color:var(--dark);line-height:1.1;margin-bottom:.4rem}
        .form-title em{color:var(--m)}
        .form-subtitle{font-size:.78rem;color:#aaa;margin-bottom:2rem}
        .form-group{margin-bottom:1.1rem}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1.1rem;margin-bottom:1.1rem}
        label{display:block;font-size:.55rem;font-weight:800;letter-spacing:.25em;text-transform:uppercase;color:var(--m);margin-bottom:.5rem;padding-left:.2rem}
        input,select{width:100%;padding:.9rem 1.15rem;background:var(--m-faint);border:1.5px solid var(--border);border-radius:1.1rem;font-family:'Plus Jakarta Sans',sans-serif;font-size:.875rem;color:var(--dark);outline:none;transition:all .25s ease;appearance:none;-webkit-appearance:none;min-height:48px;-webkit-text-size-adjust:100%}
        input::placeholder{color:#ccc}
        input:focus,select:focus{background:white;border-color:var(--m);box-shadow:0 0 0 4px rgba(100,17,34,.07)}
        .select-wrapper{position:relative}
        .select-wrapper::after{content:'';position:absolute;right:1.15rem;top:50%;transform:translateY(-50%);width:0;height:0;border-left:4px solid transparent;border-right:4px solid transparent;border-top:5px solid var(--m);opacity:.5;pointer-events:none}
        .phone-wrapper{display:flex;align-items:stretch;background:var(--m-faint);border:1.5px solid var(--border);border-radius:1.1rem;overflow:hidden;transition:all .25s ease;min-height:48px}
        .phone-wrapper:focus-within{background:white;border-color:var(--m);box-shadow:0 0 0 4px rgba(100,17,34,.07)}
        .phone-prefix{display:flex;align-items:center;gap:.4rem;padding:0 .875rem 0 1.1rem;border-right:1.5px solid var(--border);flex-shrink:0}
        .phone-prefix .flag{font-size:1rem;line-height:1}
        .phone-prefix .cc{font-size:.78rem;font-weight:700;color:var(--m)}
        .phone-wrapper input{flex:1;background:transparent;border:none;border-radius:0;padding:.9rem 1rem;min-height:unset;box-shadow:none!important}
        .phone-wrapper input:focus{background:transparent;border:none;box-shadow:none!important}
        input[type=number]::-webkit-inner-spin-button,input[type=number]::-webkit-outer-spin-button,
        input[type=tel]::-webkit-inner-spin-button,input[type=tel]::-webkit-outer-spin-button{-webkit-appearance:none;margin:0}

        /* TIME CHIP */
        .time-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:.5rem;margin-top:.5rem}
        .time-chip{cursor:pointer;text-align:center;padding:.7rem .3rem;background:var(--m-faint);border:1.5px solid var(--border);border-radius:.875rem;font-size:.72rem;font-weight:700;color:#888;transition:all .2s ease;user-select:none}
        .time-chip:hover:not(.booked):not(.closed-hours){border-color:var(--m);color:var(--m);background:var(--m-light)}
        .time-chip.selected{background:var(--m);color:white;border-color:var(--m);box-shadow:0 4px 14px rgba(100,17,34,.25)}
        .time-chip.booked{background:#f0f0f0;color:#bbb;cursor:not-allowed;text-decoration:line-through;opacity:.7}
        /* Jam di luar jam buka: disembunyikan sama sekali */
        .time-chip.closed-hours{display:none}

        /* SUBMIT BTN */
        .submit-btn{width:100%;min-height:54px;background:var(--m);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-size:.65rem;font-weight:800;letter-spacing:.2em;text-transform:uppercase;padding:1.1rem 1.5rem;border:none;border-radius:1.25rem;cursor:pointer;margin-top:.75rem;box-shadow:0 12px 35px rgba(100,17,34,.28);transition:all .3s cubic-bezier(.34,1.56,.64,1);position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;gap:.6rem}
        .submit-btn::before{content:'';position:absolute;inset:0;background:var(--m-dark);opacity:0;transition:opacity .3s}
        .submit-btn:hover{transform:translateY(-2px);box-shadow:0 18px 45px rgba(100,17,34,.35)}
        .submit-btn:hover::before{opacity:1}
        .submit-btn:active{transform:scale(.97)}
        .btn-label,.btn-icon{position:relative;z-index:1}
        .btn-icon{font-size:1rem}

        /* MODAL KONFIRMASI */
        .modal-overlay{position:fixed;inset:0;background:rgba(26,10,16,.55);backdrop-filter:blur(5px);z-index:1000;display:flex;align-items:center;justify-content:center;padding:1.25rem;opacity:0;pointer-events:none;transition:opacity .25s ease}
        .modal-overlay.show{opacity:1;pointer-events:auto}
        .modal-box{background:white;border-radius:2rem;padding:2rem;max-width:400px;width:100%;box-shadow:0 30px 80px rgba(100,17,34,.18);transform:translateY(24px) scale(.96);transition:all .35s cubic-bezier(.34,1.56,.64,1)}
        .modal-overlay.show .modal-box{transform:translateY(0) scale(1)}
        .modal-icon{width:54px;height:54px;background:var(--m-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;font-size:1.4rem}
        .modal-title{font-family:'Cormorant Garamond',serif;font-size:1.55rem;font-weight:700;font-style:italic;color:var(--dark);text-align:center;margin-bottom:.35rem}
        .modal-sub{font-size:.74rem;color:#bbb;text-align:center;margin-bottom:1.5rem;line-height:1.6}
        .modal-summary{background:var(--m-faint);border:1.5px solid var(--border);border-radius:1.1rem;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;flex-direction:column;gap:.6rem}
        .modal-row{display:flex;justify-content:space-between;align-items:center;font-size:.78rem;gap:.5rem}
        .modal-row-label{color:#bbb;font-weight:600;white-space:nowrap}
        .modal-row-value{color:var(--dark);font-weight:700;text-align:right}
        .modal-row-value.highlight{color:var(--m);font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:700}
        .modal-divider{height:1px;background:var(--border);margin:.1rem 0}
        .modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
        .modal-btn-cancel{padding:.875rem;border-radius:1rem;border:1.5px solid var(--border);background:white;color:#aaa;font-family:'Plus Jakarta Sans',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;cursor:pointer;transition:all .2s ease}
        .modal-btn-cancel:hover{border-color:var(--m);color:var(--m)}
        .modal-btn-confirm{padding:.875rem;border-radius:1rem;border:none;background:var(--m);color:white;font-family:'Plus Jakarta Sans',sans-serif;font-size:.62rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;cursor:pointer;box-shadow:0 8px 24px rgba(100,17,34,.25);transition:all .3s cubic-bezier(.34,1.56,.64,1)}
        .modal-btn-confirm:hover{background:var(--m-dark);transform:translateY(-1px);box-shadow:0 12px 30px rgba(100,17,34,.32)}

        /* SECTIONS */
        .section-wrap{max-width:1200px;margin:0 auto;padding:0 2.5rem}
        .section-eyebrow{font-size:.55rem;font-weight:800;letter-spacing:.35em;text-transform:uppercase;color:var(--m);display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem}
        .section-eyebrow::before{content:'◆';font-size:.45rem}
        .section-title{font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,4vw,3.2rem);font-weight:700;font-style:italic;color:var(--dark);line-height:1.1;margin-bottom:.5rem}
        .section-title em{color:var(--m)}
        .section-sub{font-size:.84rem;color:#999;line-height:1.75;max-width:460px;margin-bottom:2.5rem}

        /* TESTIMONI */
        .testi-section{padding:5rem 0;background:white;position:relative;z-index:1;overflow:hidden}
        .testi-section::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(100,17,34,.15),transparent)}
        .testi-section::after{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(100,17,34,.15),transparent)}
        .testi-grid{position:relative;overflow:hidden;max-width:1200px;margin:0 auto;padding:3rem 0}
        .testi-track{display:flex;gap:2rem;animation:testiMove 40s linear infinite;width:max-content}
        @keyframes testiMove{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
        .testi-grid:hover .testi-track{animation-play-state:paused}
        .testi-card{min-width:380px;max-width:380px;flex-shrink:0;padding:2.5rem;border-radius:2rem;position:relative;overflow:hidden;background:#641122!important;border:none!important;transition:all .4s cubic-bezier(.175,.885,.32,1.275);box-shadow:0 10px 30px rgba(100,17,34,.1)}
        .testi-card:hover{transform:translateY(-10px) scale(1.02);box-shadow:0 20px 50px rgba(100,17,34,.3)!important}
        .testi-card .testi-text,.testi-card .testi-name,.testi-card .testi-stars span{color:#ffffff!important}
        .testi-card .testi-service{color:rgba(255,255,255,.7)!important}
        .testi-card .testi-avatar{background:rgba(255,255,255,.15)!important;color:#ffffff!important;border:1.5px solid rgba(255,255,255,.3)!important}
        .testi-card::after{content:'"';position:absolute;top:.5rem;right:2rem;font-family:'Cormorant Garamond',serif;font-size:7rem;color:rgba(255,255,255,.07);line-height:1;pointer-events:none}
        .testi-stars{display:flex;gap:.2rem;margin-bottom:1rem}
        .testi-stars span{color:#FFD700!important;font-size:.9rem;display:inline-block}
        .testi-text{font-family:'Cormorant Garamond',serif;font-size:1.05rem;font-style:italic;line-height:1.7;margin-bottom:1.25rem;position:relative;z-index:1}
        .testi-person{display:flex;align-items:center;gap:.75rem;position:relative;z-index:1}
        .testi-avatar{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;flex-shrink:0}
        .testi-name{font-size:.78rem;font-weight:700}
        .testi-service{font-size:.6rem;letter-spacing:.05em;opacity:.8}

        /* LOKASI */
        .lokasi-section{padding:5rem 0;background:var(--cream);position:relative;z-index:1}
        .lokasi-grid{display:grid;grid-template-columns:1.1fr 1fr;gap:2.5rem;align-items:start}
        .map-wrapper{border-radius:2rem;overflow:hidden;box-shadow:0 20px 60px rgba(100,17,34,.1);border:3px solid white;height:400px}
        .map-wrapper iframe{width:100%;height:100%;border:none;display:block}
        .lokasi-info{display:flex;flex-direction:column;gap:1.25rem}
        .info-card{background:white;border-radius:1.75rem;padding:1.5rem 1.75rem;border:1.5px solid var(--border);transition:all .25s ease;position:relative;overflow:hidden}
        .info-card::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--m);transform:scaleY(0);transition:transform .3s ease;transform-origin:bottom;border-radius:0 3px 3px 0}
        .info-card:hover{box-shadow:0 10px 35px rgba(100,17,34,.07);transform:translateX(5px)}
        .info-card:hover::before{transform:scaleY(1)}
        .info-card-header{display:flex;align-items:center;gap:.875rem;margin-bottom:.875rem}
        .info-icon{width:44px;height:44px;background:var(--m-faint);border-radius:1rem;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;border:1px solid var(--border)}
        .info-card-label{font-size:.55rem;font-weight:800;letter-spacing:.25em;text-transform:uppercase;color:var(--m)}
        .info-card-value{font-family:'Cormorant Garamond',serif;font-size:1.15rem;font-weight:600;color:var(--dark);margin-bottom:.25rem}
        .info-card-sub{font-size:.76rem;color:#aaa;line-height:1.6}
        .jam-list{display:flex;flex-direction:column;gap:.4rem}
        .jam-row{display:flex;justify-content:space-between;align-items:center;padding:.45rem 0;border-bottom:1px dashed rgba(100,17,34,.08)}
        .jam-row:last-child{border-bottom:none}
        .jam-day{font-size:.76rem;font-weight:600;color:var(--dark)}
        .jam-time{font-size:.73rem;color:var(--m);font-weight:700}
        .status-badge{display:inline-flex;align-items:center;gap:.4rem;font-size:.56rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:.32rem .8rem;border-radius:100px;margin-left:.5rem}
        .status-badge.open{background:#f0faf0;color:#2d7a2d}
        .status-badge.closed{background:#fff5f0;color:#b84c00}
        .status-badge .dot{width:6px;height:6px;border-radius:50%;flex-shrink:0}
        .status-badge.open .dot{background:#3dba3d;animation:pulse-dot 1.5s ease infinite}
        .status-badge.closed .dot{background:#d4783a}
        @keyframes pulse-dot{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(1.3)}}
        .maps-btn{display:inline-flex;align-items:center;gap:.55rem;background:var(--m);color:white;font-size:.62rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase;padding:.8rem 1.4rem;border-radius:100px;text-decoration:none;box-shadow:0 6px 22px rgba(100,17,34,.25);transition:all .3s cubic-bezier(.34,1.56,.64,1);margin-top:.75rem}
        .maps-btn:hover{transform:translateY(-2px) scale(1.03);box-shadow:0 12px 32px rgba(100,17,34,.32)}

        /* FOOTER */
        .site-footer{background:var(--m-dark);padding:2.5rem;position:relative;z-index:1}
        .footer-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.25rem}
        .footer-left{display:flex;flex-direction:column;gap:.6rem}
        .footer-logo{font-family:'Cormorant Garamond',serif;font-size:1.4rem;font-weight:700;font-style:italic;color:rgba(255,255,255,.7)}
        .footer-copy{font-size:.56rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.2)}
        .footer-copy span{color:rgba(255,255,255,.45)}
        .footer-right{display:flex;flex-direction:column;align-items:center;gap:.6rem}
        .footer-social-label{font-size:.52rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:rgba(255,255,255,.25)}
        .footer-social{display:flex;align-items:center;gap:.75rem}
        .social-link{display:flex;align-items:center;gap:.55rem;text-decoration:none;padding:.55rem 1rem;border-radius:100px;border:1.5px solid rgba(255,255,255,.12);color:rgba(255,255,255,.65);font-size:.62rem;font-weight:700;letter-spacing:.08em;transition:all .25s cubic-bezier(.34,1.56,.64,1);background:rgba(255,255,255,.05)}
        .social-link:hover{background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.3);color:white;transform:translateY(-2px)}
        .social-link svg{width:16px;height:16px;flex-shrink:0}
        .social-link.ig:hover{background:linear-gradient(135deg,rgba(253,88,73,.25),rgba(131,58,180,.25));border-color:rgba(200,100,200,.4)}

        /* WA FLOAT */
        .wa-float{position:fixed;bottom:2rem;right:2rem;background:#25D366;color:white;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 28px rgba(37,211,102,.4);text-decoration:none;z-index:500;transition:all .3s cubic-bezier(.34,1.56,.64,1);animation:fadeUp .6s .4s ease both}
        .wa-float:hover{transform:scale(1.1);box-shadow:0 14px 40px rgba(37,211,102,.5)}
        .wa-float svg{width:26px;height:26px;fill:white}
        .wa-float::before{content:'Chat via WA';position:absolute;right:calc(100% + .75rem);background:var(--dark);color:white;font-size:.6rem;font-weight:700;letter-spacing:.06em;padding:.4rem .875rem;border-radius:100px;white-space:nowrap;opacity:0;transform:translateX(8px);transition:all .25s ease;pointer-events:none}
        .wa-float:hover::before{opacity:1;transform:translateX(0)}
        .sticky-cta{display:none}

        @keyframes fadeDown{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:translateY(0)}}

        @media(max-width:900px){
            .site-header{padding:1rem 1.5rem}
            .main-container{grid-template-columns:1fr;padding:1.5rem 1.25rem 3rem;gap:2rem}
            .hero-panel{position:static}
            .ornament{display:none}
            .lokasi-grid{grid-template-columns:1fr}
            .map-wrapper{height:280px}
            .footer-inner{flex-direction:column;text-align:center}
            .footer-right{align-items:center}
            .section-wrap{padding:0 1.5rem}
            .testi-card{min-width:320px;max-width:320px}
        }
        @media(max-width:640px){
            .site-header{padding:.875rem 1rem}
            .logo-text{font-size:1.4rem}
            .logo-text small{font-size:.6rem}
            .main-container{padding:1rem 1rem 5rem;gap:1.25rem}
            .hero-badge{font-size:.5rem;margin-bottom:1rem}
            .hero-headline{font-size:2.5rem;margin-bottom:1rem}
            .hero-sub{font-size:.8rem;margin-bottom:1.4rem;max-width:100%}
            .pricebook{border-radius:1.25rem}
            .pricebook-page{padding:1rem 1.1rem 1rem 1.25rem}
            .service-name{font-size:.95rem}
            .service-price{font-size:1rem}
            .quote-block{margin-top:1.25rem;padding:1.2rem 1.3rem}
            .form-panel{border-radius:1.75rem}
            .form-inner{padding:1.4rem 1.25rem 1.75rem}
            .form-title{font-size:1.8rem}
            .form-subtitle{font-size:.72rem;margin-bottom:1.4rem}
            .form-row{grid-template-columns:1fr;gap:0;margin-bottom:0}
            .form-row .form-group{margin-bottom:1rem}
            input,select{font-size:16px}
            .time-grid{gap:.4rem}
            .time-chip{font-size:.65rem;padding:.6rem .2rem}
            .submit-btn{font-size:.6rem;letter-spacing:.12em}
            .testi-section{padding:3.5rem 0}
            .testi-card{min-width:280px;max-width:280px;padding:1.75rem}
            .lokasi-section{padding:3.5rem 0}
            .section-wrap{padding:0 1rem}
            .map-wrapper{height:230px}
            .site-footer{padding:2rem 1.25rem}
            .wa-float{bottom:5.25rem;right:1.1rem;width:50px;height:50px}
            .wa-float::before{display:none}
            .sticky-cta{display:flex;position:fixed;bottom:0;left:0;right:0;background:white;padding:.875rem 1.25rem;border-top:1px solid var(--border);box-shadow:0 -8px 30px rgba(100,17,34,.08);z-index:200;gap:.875rem;align-items:center;transition:opacity .3s ease,transform .3s ease}
            .sticky-cta-text{flex:1;font-family:'Cormorant Garamond',serif;font-size:.9rem;font-style:italic;font-weight:600;color:var(--dark);line-height:1.25}
            .sticky-cta-text span{color:var(--m);display:block}
            .sticky-cta-btn{background:var(--m);color:white;font-size:.56rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase;text-decoration:none;padding:.7rem 1.1rem;border-radius:100px;white-space:nowrap;flex-shrink:0;box-shadow:0 4px 14px rgba(100,17,34,.22)}
            .modal-box{padding:1.5rem}
            .modal-title{font-size:1.3rem}
        }
        @media(max-width:380px){.hero-headline{font-size:2.1rem}.form-panel{border-radius:1.5rem}}
    </style>
</head>
<body>
<div class="deco-blob deco-blob-1"></div>
<div class="deco-blob deco-blob-2"></div>

<div class="page-wrapper">

    <header class="site-header">
        <a href="#" class="logo">
            <div class="logo-mark"><img src="{{ asset('ulan.png') }}" alt="Ulan Salon Logo"></div>
            <div class="logo-text">Ulan Salon<small>Jogja · Est. 2024</small></div>
        </a>
    </header>

    <main>
        <div class="main-container">

            <div class="hero-panel">
                <div class="hero-badge">Ulan Salon Jogja</div>
                <h1 class="hero-headline">Tampil<br><em>Elegant</em><br>Dimulai di Sini</h1>
                <p class="hero-sub">Nikmati pengalaman salon premium di Jogja dengan sentuhan eksklusif dan pelayanan tulus dari hati.</p>
                <div class="ornament"><span>Layanan Kami</span></div>

                <p class="pricelist-label">Pricelist</p>
                <div class="pricebook" id="pricebook">
                    <div class="pricebook-header">
                        <div class="pricebook-title">Layanan & Harga</div>
                        <div class="pricebook-counter" id="pb-counter">Halaman 1 / 1</div>
                    </div>
                    <div class="pricebook-viewport" id="pb-viewport">
                        @php
                            $services_chunked = $services->chunk(3);
                            $total_pages = $services_chunked->count();
                        @endphp
                        @forelse($services_chunked as $page_index => $page_services)
                        <div class="pricebook-page {{ $page_index === 0 ? 'is-active' : '' }}" data-page="{{ $page_index }}">
                            @foreach($page_services as $service)
                            <div class="service-card">
                                <div class="service-info">
                                    <span class="service-name">{{ $service->name }}</span>
                                    <span class="service-duration">⏱ {{ $service->duration }}</span>
                                </div>
                                <span class="service-price">Rp{{ number_format($service->price/1000) }}k</span>
                            </div>
                            @endforeach
                        </div>
                        @empty
                        <div class="pricebook-page is-active" data-page="0">
                            <p style="color:#ccc;font-size:.8rem;font-style:italic;padding:1rem 0;text-align:center;">Menu belum tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="pricebook-nav">
                        <div class="pricebook-dots" id="pb-dots">
                            @for($i = 0; $i < $total_pages; $i++)
                            <button class="pricebook-dot {{ $i === 0 ? 'active' : '' }}" onclick="pricebookGoTo({{ $i }})"></button>
                            @endfor
                        </div>
                        <div style="display:flex;align-items:center;gap:.75rem">
                            <span class="page-label" id="pb-page-label">1 / {{ $total_pages }}</span>
                            <div class="pricebook-arrows">
                                <button class="pricebook-btn" id="pb-prev" onclick="pricebookPrev()" disabled>&#8592;</button>
                                <button class="pricebook-btn" id="pb-next" onclick="pricebookNext()" {{ $total_pages <= 1 ? 'disabled' : '' }}>&#8594;</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="quote-block">
                    <p class="quote-text">"Setiap wanita berhak merasa cantik dan dihargai. Di Ulan Salon, kami memastikan pancaran terbaikmu selalu bersinar."</p>
                    <p class="quote-author">— Ulan Salon Jogja</p>
                </div>
            </div>

            <div class="form-panel" id="booking-form">
                <div class="ticker-wrap">
                    <div class="ticker">
                        <span>Reservasi Online</span><span>Perawatan Rambut</span>
                        <span>Manicure Pedicure</span><span>Facial Treatment</span>
                        <span>Ulan Salon Jogja</span><span>Elegance</span>
                        <span>Reservasi Online</span><span>Perawatan Rambut</span>
                        <span>Manicure Pedicure</span><span>Facial Treatment</span>
                        <span>Ulan Salon Jogja</span><span>Elegance</span>
                    </div>
                </div>
                <div class="form-inner">
                    <p class="form-eyebrow">Booking Appointment</p>
                    <h2 class="form-title">Book Your<br><em>Appointment</em> ✨</h2>
                    <p class="form-subtitle">Reservasi sekarang — datang tinggal duduk, kami siap melayani.</p>

                    <form action="{{ url('/book') }}" method="POST" id="booking-form-el">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="customer_name" placeholder="Nama Anda" required>
                            </div>
                            <div class="form-group">
                                <label>WhatsApp</label>
                                <div class="phone-wrapper">
                                    <div class="phone-prefix"><span class="flag">🇮🇩</span><span class="cc">+62</span></div>
                                    <input type="tel" name="customer_whatsapp" placeholder="8xx xxxx xxxx" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Pilih Layanan</label>
                            <div class="select-wrapper">
                                <select name="service_id" required>
                                    <option value="" disabled selected>Mau perawatan apa hari ini?</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }} — Rp{{ number_format($service->price/1000) }}k</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="booking_date" id="booking_date" required>
                            </div>
                            <div class="form-group">
                                <label>Pilih Jam</label>
                                {{--
                                    Semua slot jam yang MUNGKIN ada (gabungan semua hari).
                                    - Senin–Jumat buka 09:00–17:00 → slot: 09:00–16:00
                                    - Sabtu–Minggu buka 08:00–17:00 → slot: 08:00–16:00
                                    JS yang akan show/hide chip sesuai hari yang dipilih.
                                --}}
                                <div class="time-grid" id="time-grid">
                                    @php
                                        $listJam = [
                                            '08:00', // Sabtu & Minggu saja
                                            '09:00',
                                            '10:00',
                                            '11:00',
                                            '12:00',
                                            '13:00',
                                            '14:00',
                                            '15:00',
                                            '16:00',
                                            '17:00',
                                        ];
                                    @endphp
                                    @foreach($listJam as $jam)
                                        @php $isBooked = in_array((string)$jam, $bookedTimes ?? []); @endphp
                                        <div class="time-chip {{ $isBooked ? 'booked' : '' }}"
                                             @if(!$isBooked) onclick="selectTime(this)" @endif
                                             data-time="{{ $jam }}">{{ $jam }}</div>
                                    @endforeach
                                </div>
                                <input type="hidden" name="booking_time" id="booking_time_hidden" required>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">
                            <span class="btn-label">Reservasi Sekarang</span>
                            <span class="btn-icon">→</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    <section class="testi-section">
        <div class="testi-grid">
            <div class="testi-track">
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Udah langganan di sini dari awal buka! Kapsternya ramah, hasilnya selalu memuaskan dan nggak pernah mengecewakan. Tempat terbaik di Jogja."</p><div class="testi-person"><div class="testi-avatar">R</div><div><div class="testi-name">Rizka Amalia</div><div class="testi-service">Creambath + Hair Coloring</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Booking online-nya sangat mudah! Langsung dapat konfirmasi WA. Datang tinggal duduk, tidak perlu antri lama. Sangat direkomendasikan!"</p><div class="testi-person"><div class="testi-avatar">N</div><div><div class="testi-name">Nadia Putri</div><div class="testi-service">Manicure & Pedicure</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Facial di sini hasilnya luar biasa! Kulit langsung cerah dan glowing. Mbak-mbaknya profesional dan sabar menjelaskan tips perawatan kulit."</p><div class="testi-person"><div class="testi-avatar">S</div><div><div class="testi-name">Sinta Dewi</div><div class="testi-service">Facial Treatment</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Harga terjangkau dengan kualitas premium! Tempatnya nyaman dan wangi. Sempurna untuk self-reward setelah seminggu bekerja keras."</p><div class="testi-person"><div class="testi-avatar">A</div><div><div class="testi-name">Ayu Rahayu</div><div class="testi-service">Creambath</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Pertama kali coba hair coloring di sini dan hasilnya luar biasa! Warna rata, rambut tidak rusak. Mbak Ulan benar-benar profesional!"</p><div class="testi-person"><div class="testi-avatar">F</div><div><div class="testi-name">Fitri Handayani</div><div class="testi-service">Hair Coloring</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Bawa mama ke sini dan beliau langsung jatuh cinta dengan pelayanannya! Sekarang kami jadi pelanggan tetap bersama. Terima kasih Ulan Salon! 🌹"</p><div class="testi-person"><div class="testi-avatar">D</div><div><div class="testi-name">Dina Marlina</div><div class="testi-service">Manicure & Pedicure</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Udah langganan di sini dari awal buka! Kapsternya ramah, hasilnya selalu memuaskan. Tempat terbaik di Jogja."</p><div class="testi-person"><div class="testi-avatar">R</div><div><div class="testi-name">Rizka Amalia</div><div class="testi-service">Creambath + Hair Coloring</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Booking online cepat dan praktis! Langsung dapat konfirmasi WA."</p><div class="testi-person"><div class="testi-avatar">N</div><div><div class="testi-name">Nadia Putri</div><div class="testi-service">Manicure & Pedicure</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Facial di sini hasilnya luar biasa! Kulit langsung cerah dan glowing."</p><div class="testi-person"><div class="testi-avatar">S</div><div><div class="testi-name">Sinta Dewi</div><div class="testi-service">Facial Treatment</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Harga terjangkau dengan kualitas premium! Tempat terbaik untuk self-reward."</p><div class="testi-person"><div class="testi-avatar">A</div><div><div class="testi-name">Ayu Rahayu</div><div class="testi-service">Creambath</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Hair coloring pertama kali di sini — hasilnya luar biasa! Warna rata, rambut tidak rusak."</p><div class="testi-person"><div class="testi-avatar">F</div><div><div class="testi-name">Fitri Handayani</div><div class="testi-service">Hair Coloring</div></div></div></div>
                <div class="testi-card"><div class="testi-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><p class="testi-text">"Bawa mama ke sini dan beliau langsung jatuh cinta! Kami jadi pelanggan tetap bersama. 🌹"</p><div class="testi-person"><div class="testi-avatar">D</div><div><div class="testi-name">Dina Marlina</div><div class="testi-service">Manicure & Pedicure</div></div></div></div>
            </div>
        </div>
    </section>

    <section class="lokasi-section" id="lokasi">
        <div class="section-wrap">
            <p class="section-eyebrow">Temukan Kami</p>
            <h2 class="section-title">Lokasi &amp; <em>Jam Buka</em></h2>
            <p class="section-sub">Mudah dijangkau di Jogja. Parkir tersedia, tinggal datang dan nikmati perawatan terbaik.</p>
            <div class="lokasi-grid">
                <div class="map-wrapper">
                    <iframe src="https://maps.google.com/maps?q=Ulan+Salon+Yogyakarta&output=embed" allowfullscreen loading="lazy"></iframe>
                </div>
                <div class="lokasi-info">
                    <div class="info-card">
                        <div class="info-card-header"><div class="info-icon">📍</div><div class="info-card-label">Alamat</div></div>
                        <div class="info-card-value">Pereng Wetan, Argorejo, Kec. Sedayu, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55752</div>

                        <a href="https://maps.google.com/?q=Ulan+Salon+Yogyakarta" target="_blank" class="maps-btn">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                            Buka di Google Maps
                        </a>
                    </div>
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-icon">🕐</div>
                            <div>
                                <div class="info-card-label">Jam Operasional</div>
                                <span class="status-badge open" id="open-badge"><span class="dot"></span>Buka Hari Ini</span>
                            </div>
                        </div>
                        <div class="jam-list">
                            <div class="jam-row"><span class="jam-day">Senin – Jumat</span><span class="jam-time">09:00 – 17:00</span></div>
                            <div class="jam-row"><span class="jam-day">Sabtu – Minggu</span><span class="jam-time">08:00 – 17:00</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-left">
                <div class="footer-logo">Ulan Salon Jogja</div>
                <div class="footer-copy">&copy; 2026 <span>Ulan Salon Jogja</span> · Handcrafted with Love by <span>hazediv</span></div>
            </div>
            <div class="footer-right">
                <div class="footer-social-label">Ikuti Kami</div>
                <div class="footer-social">
                    <a href="https://www.instagram.com/ulan.salon/" target="_blank" rel="noopener noreferrer" class="social-link ig">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/>
                        </svg>
                        @ulan.salon
                    </a>
                </div>
            </div>
        </div>
    </footer>

</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal-overlay" id="confirm-modal">
    <div class="modal-box">
        <div class="modal-icon">📋</div>
        <div class="modal-title">Konfirmasi Reservasi</div>
        <div class="modal-sub">Pastikan data di bawah sudah benar<br>sebelum melanjutkan.</div>
        <div class="modal-summary">
            <div class="modal-row">
                <span class="modal-row-label">Nama</span>
                <span class="modal-row-value" id="m-nama">—</span>
            </div>
            <div class="modal-divider"></div>
            <div class="modal-row">
                <span class="modal-row-label">Layanan</span>
                <span class="modal-row-value" id="m-layanan">—</span>
            </div>
            <div class="modal-divider"></div>
            <div class="modal-row">
                <span class="modal-row-label">Tanggal</span>
                <span class="modal-row-value" id="m-tanggal">—</span>
            </div>
            <div class="modal-divider"></div>
            <div class="modal-row">
                <span class="modal-row-label">Jam</span>
                <span class="modal-row-value highlight" id="m-jam">—</span>
            </div>
        </div>
        <div class="modal-actions">
            <button class="modal-btn-cancel" id="modal-batal">Batal</button>
            <button class="modal-btn-confirm" id="modal-lanjut">Lanjut Reservasi →</button>
        </div>
    </div>
</div>

{{-- STICKY CTA --}}
<div class="sticky-cta" id="sticky-cta">
    <div class="sticky-cta-text">Mau tampil elegant hari ini?<span>Booking cuma 1 menit!</span></div>
    <a href="#booking-form" class="sticky-cta-btn">Book Sekarang</a>
</div>

{{-- WA FLOAT --}}
<a href="https://wa.me/6281217963526?text=Halo%20Ulan%20Salon%2C%20saya%20ingin%20bertanya%20tentang%20layanan!" target="_blank" class="wa-float" aria-label="Chat WhatsApp">
    <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
</a>

<script>
// ═══════════════════════════
//  PRICEBOOK
// ═══════════════════════════
(function () {
    const pages = Array.from(document.querySelectorAll('.pricebook-page'));
    const dots  = Array.from(document.querySelectorAll('.pricebook-dot'));
    const vp    = document.getElementById('pb-viewport');
    const total = pages.length;
    let cur = 0, busy = false;
    const DUR = 450;

    function lockHeight() {
        const vpW = vp.offsetWidth;
        pages.forEach(p => {
            p.style.cssText = 'visibility:hidden;position:relative;inset:auto;transform:none;opacity:1;transition:none;pointer-events:none;width:' + vpW + 'px;';
        });
        let max = 0;
        pages.forEach(p => { if (p.offsetHeight > max) max = p.offsetHeight; });
        vp.style.height = (max + 2) + 'px';
        pages.forEach((p, i) => {
            p.style.cssText = '';
            p.className = 'pricebook-page' + (i === 0 ? ' is-active' : '');
        });
    }

    function updateUI() {
        const c  = document.getElementById('pb-counter');
        const l  = document.getElementById('pb-page-label');
        const pv = document.getElementById('pb-prev');
        const nx = document.getElementById('pb-next');
        if (c)  c.textContent = 'Halaman ' + (cur+1) + ' / ' + total;
        if (l)  l.textContent = (cur+1) + ' / ' + total;
        if (pv) pv.disabled   = cur === 0;
        if (nx) nx.disabled   = cur === total - 1;
        dots.forEach((d, i) => d.classList.toggle('active', i === cur));
    }

    function goTo(idx, dir) {
        if (busy || idx === cur || idx < 0 || idx >= total) return;
        busy = true;
        const out = pages[cur], inn = pages[idx];
        if (dir === 'next') {
            inn.className = 'pricebook-page'; void inn.offsetWidth;
            out.className = 'pricebook-page is-passed';
            inn.className = 'pricebook-page is-active';
        } else {
            inn.className = 'pricebook-page is-passed'; void inn.offsetWidth;
            out.className = 'pricebook-page';
            inn.className = 'pricebook-page is-active';
        }
        cur = idx; updateUI();
        setTimeout(() => { busy = false; }, DUR);
    }

    window.pricebookNext = () => goTo(cur + 1, 'next');
    window.pricebookPrev = () => goTo(cur - 1, 'prev');
    window.pricebookGoTo = i  => goTo(i, i > cur ? 'next' : 'prev');

    let tx = 0;
    if (vp) {
        vp.addEventListener('touchstart', e => { tx = e.changedTouches[0].clientX; }, {passive:true});
        vp.addEventListener('touchend',   e => {
            const d = tx - e.changedTouches[0].clientX;
            if (Math.abs(d) > 40) d > 0 ? pricebookNext() : pricebookPrev();
        }, {passive:true});
    }

    (document.fonts ? document.fonts.ready : Promise.resolve())
        .then(() => { lockHeight(); updateUI(); });
    window.addEventListener('resize', lockHeight);
})();

// ═══════════════════════════
//  TIME PICKER
// ═══════════════════════════
function selectTime(el) {
    if (el.classList.contains('booked') || el.classList.contains('closed-hours')) return;
    document.querySelectorAll('.time-chip').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('booking_time_hidden').value = el.getAttribute('data-time');
}

// ═══════════════════════════════════════════════════════
//  JAM OPERASIONAL PER HARI
//  Senin–Jumat (1–5) : buka 09:00, tutup 17:00
//  Sabtu–Minggu (6,0): buka 08:00, tutup 17:00
//
//  Slot yang tampil = jam >= bukaDari DAN jam < tutup
//  (tutup 17:00 → slot terakhir 16:00 karena service
//   dimulai jam itu dan selesai sebelum/saat tutup)
// ═══════════════════════════════════════════════════════
function getJamBuka(dateStr) {
    const day = new Date(dateStr + 'T00:00:00').getDay(); // 0=Minggu, 6=Sabtu
    if (day >= 1 && day <= 5) return { dari: '09:00', sampai: '17:01' }; // inklusif 17:00
    return { dari: '08:00', sampai: '17:01' }; // Sabtu & Minggu, inklusif 17:00
}

function applyJamOperasional(dateStr) {
    const { dari, sampai } = getJamBuka(dateStr);
    document.querySelectorAll('.time-chip').forEach(chip => {
        const t = chip.dataset.time;
        // Tampilkan hanya slot >= dari DAN < sampai
        if (t >= dari && t < sampai) {
            chip.classList.remove('closed-hours');
        } else {
            chip.classList.add('closed-hours');
            chip.classList.remove('selected', 'booked');
            chip.onclick = null;
        }
    });
}

// ═══════════════════════════════════════════════════════
//  FETCH BOOKED TIMES dari DB untuk tanggal terpilih
// ═══════════════════════════════════════════════════════
function fetchBookedTimes() {
    const date = document.getElementById('booking_date').value;
    if (!date) return;

    // 1. Terapkan jam operasional dulu
    applyJamOperasional(date);

    // 2. Fetch jam yang sudah dipesan dari DB
    fetch('/booked-times?date=' + date)
        .then(r => r.json())
        .then(booked => {
            // Hanya update chip yang tidak closed-hours
            document.querySelectorAll('.time-chip:not(.closed-hours)').forEach(chip => {
                const t = chip.dataset.time;
                if (booked.includes(t)) {
                    chip.classList.add('booked');
                    chip.classList.remove('selected');
                    chip.onclick = null;
                } else {
                    chip.classList.remove('booked');
                    chip.onclick = function() { selectTime(this); };
                }
            });
            // Reset hidden jika jam terpilih tidak valid lagi
            const hidden = document.getElementById('booking_time_hidden');
            if (hidden.value) {
                const chip = document.querySelector(`.time-chip[data-time="${hidden.value}"]`);
                if (!chip || chip.classList.contains('booked') || chip.classList.contains('closed-hours')) {
                    hidden.value = '';
                    document.querySelectorAll('.time-chip').forEach(c => c.classList.remove('selected'));
                }
            }
        })
        .catch(() => {});
}

// Init tanggal hari ini
const dIn = document.getElementById('booking_date');
if (dIn) {
    dIn.min = dIn.value = new Date().toISOString().split('T')[0];
    dIn.addEventListener('change', fetchBookedTimes);
    fetchBookedTimes(); // jalankan saat halaman dibuka
}

// ═══════════════════════════
//  MODAL KONFIRMASI
// ═══════════════════════════
const bookingFormEl = document.getElementById('booking-form-el');
const modal         = document.getElementById('confirm-modal');
let formConfirmed   = false;

if (bookingFormEl && modal) {
    bookingFormEl.addEventListener('submit', function(e) {
        if (formConfirmed) return;
        e.preventDefault();

        const nama    = bookingFormEl.querySelector('[name="customer_name"]').value.trim();
        const telp    = bookingFormEl.querySelector('[name="customer_whatsapp"]').value.trim();
        const layanan = bookingFormEl.querySelector('[name="service_id"]');
        const tanggal = bookingFormEl.querySelector('[name="booking_date"]').value;
        const jam     = document.getElementById('booking_time_hidden').value;

        if (!nama || !telp || !layanan.value || !tanggal || !jam) {
            alert('Mohon lengkapi semua data terlebih dahulu, termasuk pilih jam.');
            return;
        }

        document.getElementById('m-nama').textContent    = nama;
        document.getElementById('m-layanan').textContent = layanan.options[layanan.selectedIndex].text;
        document.getElementById('m-tanggal').textContent = tanggal;
        document.getElementById('m-jam').textContent     = jam + ' WIB';

        modal.classList.add('show');
    });

    document.getElementById('modal-batal').addEventListener('click', () => {
        modal.classList.remove('show');
    });

    modal.addEventListener('click', e => {
        if (e.target === modal) modal.classList.remove('show');
    });

    document.getElementById('modal-lanjut').addEventListener('click', () => {
        formConfirmed = true;
        modal.classList.remove('show');
        bookingFormEl.submit();
    });
}

// ═══════════════════════════
//  STICKY CTA
// ═══════════════════════════
const formPanel = document.getElementById('booking-form');
const cta       = document.getElementById('sticky-cta');
if (formPanel && cta) {
    new IntersectionObserver(entries => {
        const v = entries[0].isIntersecting;
        cta.style.opacity       = v ? '0' : '1';
        cta.style.transform     = v ? 'translateY(100%)' : 'translateY(0)';
        cta.style.pointerEvents = v ? 'none' : 'auto';
    }, {threshold:.15}).observe(formPanel);
}

// ═══════════════════════════
//  OPEN/CLOSED BADGE
// ═══════════════════════════
const badge = document.getElementById('open-badge');
if (badge) {
    const n=new Date(), d=n.getDay(), h=n.getHours();
    const open = (d >= 1 && d <= 5 && h >= 9 && h <= 17) ||
                 ((d === 0 || d === 6) && h >= 8 && h <= 17);
    if (!open) {
        badge.className = 'status-badge closed';
        badge.innerHTML = '<span class="dot"></span>Sedang Tutup';
    }
}
</script>
</body>
</html>
