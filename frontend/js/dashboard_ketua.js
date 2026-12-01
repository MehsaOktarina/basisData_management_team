 (function(){var s=document.getElementById('sidebar'),o=document.getElementById('overlay');
    function t(x){s.classList.toggle('sidebar-open',x);o.classList.toggle('show',x)}
    document.getElementById('menuToggle').onclick=function(){t(true)};
    document.getElementById('closeSidebar').onclick=function(){t(false)};o.onclick=function(){t(false)};
    var d=document.getElementById('today');if(d){d.textContent=new Date().toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'})}})();