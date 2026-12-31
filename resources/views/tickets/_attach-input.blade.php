{{-- WHMCS-style attachment: Choose file + Add More --}}
<div class="attach-box">
<label>সংযুক্তি (Attachment)</label>
<div class="attach-rows">
<div class="attach-row"><input type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.gif,.txt,.pdf,.zip,.csv,.doc,.docx,.xls,.xlsx,.xlsm,.log,.mp3,.wav">
<button type="button" class="btn small ghost attach-add">＋ আরও যোগ করুন</button></div>
</div>
<small>{{ \App\Support\Tickets::attachmentNote() }}</small>
</div>
@once
<script>
document.addEventListener('click',function(e){
 if(!e.target.classList.contains('attach-add'))return;
 var rows=e.target.closest('.attach-box').querySelector('.attach-rows');
 if(rows.children.length>=5){alert('একবারে সর্বোচ্চ ৫টি ফাইল দেওয়া যাবে।');return;}
 var row=rows.children[0].cloneNode(true);
 row.querySelector('input[type=file]').value='';
 var btn=row.querySelector('.attach-add');btn.textContent='✕ বাদ দিন';btn.classList.remove('attach-add');btn.classList.add('attach-remove');
 rows.appendChild(row);
});
document.addEventListener('click',function(e){
 if(e.target.classList.contains('attach-remove'))e.target.closest('.attach-row').remove();
});
</script>
@endonce
