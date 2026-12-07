/* Gathered Table: shared scripts (nav toggle, recipe filter, form validation) */
(function(){
  /* 1. Mobile nav */
  var btn=document.getElementById('navToggle'),menu=document.getElementById('navLinks');
  function setOpen(o){menu.classList.toggle('open',o);btn.setAttribute('aria-expanded',o);}
  btn.addEventListener('click',function(){setOpen(!menu.classList.contains('open'));});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')setOpen(false);});
  window.matchMedia('(min-width:800px)').addEventListener('change',function(){setOpen(false);});

  /* 2. Recipe filter + search (recipes.html only); also reads ?tag=coast from links */
  var grid=document.getElementById('recipeGrid');
  if(grid){
    var tag='all',box=document.getElementById('searchBox'),note=document.getElementById('resultsNote'),count=document.getElementById('count');
    var buttons=document.querySelectorAll('.filter');
    function apply(){
      var q=box.value.toLowerCase().trim(),n=0;
      grid.querySelectorAll('.recipe-card').forEach(function(c){
        var text=(c.querySelector('h3').textContent+' '+c.querySelector('p').textContent+' '+c.dataset.tags).toLowerCase();
        var show=(tag==='all'||c.dataset.tags.indexOf(tag)>-1)&&(!q||text.indexOf(q)>-1);
        c.hidden=!show;if(show)n++;
      });
      count.textContent=n+(n===1?' recipe':' recipes');
      note.textContent=n?((tag==='all'&&!q)?'Showing all recipes':'Showing matching recipes'):'No recipes match. Try another filter or search.';
    }
    function pick(t){tag=t;buttons.forEach(function(x){var on=x.dataset.tag===t;x.classList.toggle('active',on);x.setAttribute('aria-pressed',on);});apply();}
    buttons.forEach(function(b){b.addEventListener('click',function(){pick(b.dataset.tag);});});
    box.addEventListener('input',apply);
    var want=new URLSearchParams(location.search).get('tag');
    if(want&&document.querySelector('.filter[data-tag="'+want+'"]'))pick(want);
  }

  /* 3. Form validation (every <form class="vform">) */
  function check(f){
    var msg=true;
    if(f.type==='radio'){
      var g=f.form.querySelectorAll('[name="'+f.name+'"]');
      if(!Array.prototype.some.call(g,function(r){return r.checked;}))msg='Please choose one.';
      f=g[0];
    }else{
      var v=f.value.trim();
      if(f.required&&v==='')msg='This field is required.';
      else if(f.type==='email'&&v&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v))msg='Enter a valid email like name@example.com.';
      else if(f.dataset.min&&v&&v.length<+f.dataset.min)msg='Please write at least '+f.dataset.min+' characters.';
    }
    var err=document.getElementById(f.id+'-err');
    if(err)err.textContent=msg===true?'':msg;
    f.setAttribute('aria-invalid',msg===true?'false':'true');
    return msg===true;
  }
  document.querySelectorAll('.vform').forEach(function(form){
    form.noValidate=true;
    var fields=form.querySelectorAll('input:not([type=radio]),select,textarea'),radios=form.querySelectorAll('input[type=radio]');
    fields.forEach(function(f){
      f.addEventListener('blur',function(){check(f);});
      f.addEventListener('input',function(){if(f.getAttribute('aria-invalid')==='true')check(f);});
    });
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var bad=[],seen={};
      fields.forEach(function(f){if(!check(f))bad.push(f);});
      radios.forEach(function(r){if(!seen[r.name]){seen[r.name]=1;if(!check(r))bad.push(r);}});
      var status=form.querySelector('.form-status');
      if(bad.length){bad[0].focus();if(status)status.textContent='';return;}
      if(form.hasAttribute('data-native')){form.submit();return;} /* PHP page saves it to MySQL */
      var url=form.dataset.endpoint;
      function show(t){if(status){status.textContent=t;status.focus();}}
      if(!url){form.reset();show(form.dataset.success||'Thank you!');return;}
      fetch(url,{method:'POST',body:new FormData(form)})
        .then(function(r){return r.json();})
        .then(function(d){if(d.ok)form.reset();show(d.message);})
        .catch(function(){show('Something went wrong. Please try again.');});
    });
  });
  /* Move focus to a server-side status message (after the PHP redirect) */
  document.querySelectorAll('.form-status').forEach(function(s){if(s.textContent.trim())s.focus();});
})();
