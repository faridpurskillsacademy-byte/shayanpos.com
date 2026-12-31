<script>
document.querySelectorAll('.passwrap .eye').forEach(function(btn){
  btn.addEventListener('click',function(){
    var input=btn.parentElement.querySelector('input');
    var show=input.type==='password';
    input.type=show?'text':'password';
    btn.setAttribute('aria-pressed',show);
    btn.setAttribute('aria-label',show?'পাসওয়ার্ড লুকান':'পাসওয়ার্ড দেখুন');
    btn.querySelector('.eye-open').hidden=show;
    btn.querySelector('.eye-closed').hidden=!show;
    input.focus();
  });
});
</script>
