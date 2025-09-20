// Lightweight 3D/parallax helper
(function(){
    'use strict';

    function bindTilt(sceneSelector, cardSelector, options){
        const scenes = document.querySelectorAll(sceneSelector);
        const opts = Object.assign({maxTilt:12,perspective:1000,speed:300,scale:1.02}, options || {});

        scenes.forEach(scene => {
            const card = scene.querySelector(cardSelector) || scene;
            let bounds = null;
            let raf = null;

            function updateBounds(){ bounds = scene.getBoundingClientRect(); }
            updateBounds();
            window.addEventListener('resize', updateBounds);

            function handleMove(clientX, clientY){
                if (!bounds) return;
                const relX = (clientX - bounds.left) / bounds.width;
                const relY = (clientY - bounds.top) / bounds.height;
                const tiltX = (opts.maxTilt/2 - relY * opts.maxTilt).toFixed(2);
                const tiltY = (relX * opts.maxTilt - opts.maxTilt/2).toFixed(2);
                const transform = `perspective(${opts.perspective}px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale(${opts.scale})`;
                card.style.transform = transform;
            }

            function handleLeave(){
                card.style.transition = `transform ${opts.speed}ms cubic-bezier(.2,.9,.2,1)`;
                card.style.transform = `perspective(${opts.perspective}px) rotateX(0deg) rotateY(0deg) scale(1)`;
                setTimeout(()=>{ card.style.transition = ''; }, opts.speed + 10);
            }

            scene.addEventListener('mousemove', function(e){
                card.style.transition = '';
                if (raf) cancelAnimationFrame(raf);
                raf = requestAnimationFrame(()=> handleMove(e.clientX, e.clientY));
            });

            scene.addEventListener('mouseleave', function(){
                if (raf) cancelAnimationFrame(raf);
                handleLeave();
            });

            // touch support
            scene.addEventListener('touchstart', function(e){ updateBounds(); });
            scene.addEventListener('touchmove', function(e){
                const t = e.touches[0];
                if (!t) return;
                e.preventDefault();
                if (raf) cancelAnimationFrame(raf);
                raf = requestAnimationFrame(()=> handleMove(t.clientX, t.clientY));
            }, {passive:false});
            scene.addEventListener('touchend', function(){ handleLeave(); });
        });
    }

    // auto-bind common selectors
    document.addEventListener('DOMContentLoaded', function(){
        try {
            bindTilt('.scene', '.card-3d', {maxTilt:10,perspective:1200,speed:350,scale:1.03});
            bindTilt('.hero', '.hero-3d', {maxTilt:6,perspective:1400,speed:450,scale:1.02});
            // gentle hero-showcase parallax
            const hero = document.querySelector('.hero');
            const showcase = document.querySelector('.hero-showcase');
            if (hero && showcase) {
                let raf2 = null;
                let bounds = hero.getBoundingClientRect();
                window.addEventListener('resize', ()=> bounds = hero.getBoundingClientRect());
                hero.addEventListener('mousemove', (e)=>{
                    const relX = (e.clientX - bounds.left) / bounds.width - 0.5; // -0.5 .. 0.5
                    const relY = (e.clientY - bounds.top) / bounds.height - 0.5;
                    const tx = relX * 20; // px
                    const ty = relY * 12;
                    if (raf2) cancelAnimationFrame(raf2);
                    raf2 = requestAnimationFrame(()=>{
                        showcase.style.transform = `translate3d(${tx}px, ${ty}px, 0) scale(1.01)`;
                        showcase.style.transition = 'transform 300ms cubic-bezier(.2,.9,.2,1)';
                    });
                });
                hero.addEventListener('mouseleave', ()=>{
                    if (raf2) cancelAnimationFrame(raf2);
                    showcase.style.transition = 'transform 600ms cubic-bezier(.2,.9,.2,1)';
                    showcase.style.transform = '';
                });
            }
        } catch (e) {
            // fail silently
            console.error('3d.js init error', e);
        }
    });
})();
