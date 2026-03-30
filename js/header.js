// header.js: Update the clock in the header and provide small helper behaviors
(function(){
    function pad(n){ return (n<10? '0'+n : n); }
    function updateClock(){
        var now = new Date();
        var hours = pad(now.getHours());
        var minutes = pad(now.getMinutes());
        var seconds = pad(now.getSeconds());
        var day = pad(now.getDate());
        var month = pad(now.getMonth() + 1);
        var year = now.getFullYear();

        var timeEl = document.getElementById('current-time');
        var dateEl = document.getElementById('current-date');
        if(timeEl) timeEl.textContent = hours + ':' + minutes + ':' + seconds;
        if(dateEl) dateEl.textContent = day + '/' + month + '/' + year;
    }
    // Initialize
    updateClock();
    // Update every second
    setInterval(updateClock, 1000);

    // If desired, add click handlers to auth buttons to ensure navigation on older browsers
    document.addEventListener('DOMContentLoaded', function(){
        var login = document.querySelector('.btn-login');
        var register = document.querySelector('.btn-register');
        if(login){ 
                login.addEventListener('click', function(e){ e.stopPropagation(); /* force navigation in edge cases */ window.location.href = login.getAttribute('href'); });
        }
        if(register){ 
            register.addEventListener('click', function(e){ e.stopPropagation(); try { window.location.href = register.getAttribute('href'); } catch(e){ /* ignore */ } });
            register.addEventListener('mousedown', function(e){ try { window.location.href = register.getAttribute('href'); } catch(err){} });
        }
    });

        // Delegated click handler: if something prevents default or intercepts events,
        // this will still navigate to the target href.
        document.addEventListener('click', function(e){
            var btn = e.target.closest('.btn-login, .btn-register');
            if(btn && btn.tagName === 'A'){
                e.preventDefault();
                var href = btn.getAttribute('href');
                if(href){ window.location.href = href; }
            }
        }, {capture: true});
})();
