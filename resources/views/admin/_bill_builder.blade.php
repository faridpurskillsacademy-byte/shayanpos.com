{{-- Dynamic bill builder: template click-e auto bill, hate lekha lagbe na --}}
<div class="bill-builder" data-bill-builder>
  <div class="bill-head">
    <div><h2>🧾 বিল আইটেম</h2><p>টেমপ্লেটে ক্লিক করলেই প্যাকেজ অনুযায়ী দামসহ বিল সাজানো হবে। চাইলে আইটেম যোগ/বাদ/দাম বদলানো যাবে।</p></div>
  </div>
  <div class="bill-templates">
    <button type="button" class="btn small" data-template="lifetime">এককালীন প্যাকেজ</button>
    <button type="button" class="btn small" data-template="monthly3">মাসিক — ৩ মাস</button>
    <button type="button" class="btn small" data-template="monthly12">মাসিক — বার্ষিক (২ মাস ফ্রি)</button>
    <button type="button" class="btn small ghost" data-template="support">সাপোর্ট রিনিউ (১ মাস)</button>
    <button type="button" class="btn small ghost" data-template="outlet">অতিরিক্ত আউটলেট যোগ</button>
  </div>
  <div class="bill-rows" data-bill-rows></div>
  <button type="button" class="btn small ghost" data-add-row>➕ আইটেম যোগ করুন</button>
  <div class="bill-foot">
    <label>ডিসকাউন্ট ধরন<select name="discount_type" data-discount-type>
      <option value="" @selected(empty($discountType))>নেই</option><option value="percent" @selected(($discountType ?? null)==='percent')>শতাংশ %</option><option value="fixed" @selected(($discountType ?? null)==='fixed')>নির্দিষ্ট টাকা</option></select></label>
    <label>ডিসকাউন্ট মান<input type="number" name="discount_value" min="0" value="{{ $discountValue ?? 0 }}" data-discount-value></label>
    <label>ডিসকাউন্টের কারণ<input name="discount_reason" placeholder="লঞ্চ অফার" value="{{ $discountReason ?? '' }}"></label>
    <label>অগ্রিম %<input type="number" name="advance_percent" min="0" max="100" value="{{ $advancePercent ?? 50 }}" data-advance-percent>
      <small>এককালীনে ৫০% · মাসিকে ১০০%</small></label>
    <label>পেমেন্টের শেষ তারিখ<input type="date" name="due_date" value="{{ $dueDate ?? now()->addDays(7)->toDateString() }}"></label>
    <label>নোট<input name="notes" placeholder="ঐচ্ছিক" value="{{ $notes ?? '' }}"></label>
  </div>
  <div class="bill-totals">
    <div><span>সাবটোটাল</span><b data-bill-subtotal>৳0</b></div>
    <div><span>ডিসকাউন্ট</span><b data-bill-discount>- ৳0</b></div>
    <div class="grand"><span>মোট বিল</span><b data-bill-total>৳0</b></div>
    <div class="advance"><span>এখন অগ্রিম প্রদেয়</span><b data-bill-advance>৳0</b></div>
    <div><span>পরে বকেয়া থাকবে</span><b data-bill-due>৳0</b></div>
  </div>
</div>
<script>
(function(){
  const root=document.currentScript.previousElementSibling;
  const presets=@json($presets), products=@json($products), outlet=@json(config('shayanpos.extra_outlet'));
  const rowsEl=root.querySelector('[data-bill-rows]'); let seq=0;
  const form=root.closest('form');
  const money=n=>'৳'+Math.round(n).toLocaleString('en-US');
  function product(){const s=form.querySelector('[name=product]');if(s)return s.value;
    const c=form.querySelector('[name=client_id] option:checked');return c?c.dataset.product:'pos';}
  function model(){const s=form.querySelector('[name=billing_model]');if(s)return s.value;
    const c=form.querySelector('[name=client_id] option:checked');return c?c.dataset.model:'lifetime';}
  function preset(code){return presets.find(p=>p.code===code)||presets[presets.length-1];}
  function addRow(item){
    item=item||{code:'custom',description:'',quantity:1,unit_price:0}; const i=seq++;
    const row=document.createElement('div');row.className='bill-row';
    row.innerHTML=`<label>আইটেম<select name="items[${i}][code]" data-code>${presets.map(p=>`<option value="${p.code}">${p.label}${p.price?' — '+money(p.price):''}</option>`).join('')}</select></label>
    <label class="grow">বিবরণ<input name="items[${i}][description]" data-desc required></label>
    <label>পরিমাণ<input type="number" name="items[${i}][quantity]" data-qty min="1" max="1000" required></label>
    <label>একক দাম (৳)<input type="number" name="items[${i}][unit_price]" data-unit min="0" required></label>
    <div class="bill-line"><small>লাইন মোট</small><b data-line>৳0</b></div>
    <button type="button" class="bill-remove" title="বাদ দিন">✕</button>`;
    rowsEl.appendChild(row);
    const code=row.querySelector('[data-code]'),desc=row.querySelector('[data-desc]'),
      qty=row.querySelector('[data-qty]'),unit=row.querySelector('[data-unit]');
    code.value=item.code||'custom';desc.value=item.description||preset(code.value).label;
    qty.value=item.quantity||1;unit.value=item.unit_price??preset(code.value).price;
    code.addEventListener('change',()=>{const p=preset(code.value);desc.value=p.label;unit.value=p.price;calc();});
    [desc,qty,unit].forEach(el=>el.addEventListener('input',calc));
    row.querySelector('.bill-remove').addEventListener('click',()=>{row.remove();calc();});
    calc(); return row;
  }
  function clear(){rowsEl.innerHTML='';}
  function template(kind){
    const pr=product(),p=products[pr],name=p.name;
    const adv=root.querySelector('[data-advance-percent]');
    if(kind==='outlet'){const m=model();
      addRow(m==='monthly'?{code:'outlet_monthly',description:'অতিরিক্ত আউটলেট (প্রতি মাস)',quantity:1,unit_price:outlet.monthly_price}
        :{code:'outlet_lifetime',description:'অতিরিক্ত আউটলেট',quantity:1,unit_price:outlet.lifetime_price});return;}
    clear();
    if(kind==='lifetime'){adv.value=50;
      addRow({code:pr+'_lifetime',description:name+' এককালীন লাইসেন্স (এক মাস ফ্রি সাপোর্টসহ)',quantity:1,unit_price:p.lifetime_price});}
    else if(kind==='support'){adv.value=100;
      addRow({code:'support_'+pr,description:'সাপোর্ট ফি — '+name,quantity:1,unit_price:p.support_monthly});}
    else{const months=kind==='monthly12'?12:3,paid=months>=12?months-2:months;adv.value=100;
      addRow({code:'setup_'+pr,description:'সেটআপ ফি — '+name+' (ওয়ান-টাইম)',quantity:1,unit_price:p.setup_fee});
      addRow({code:'monthly_'+pr,description:'মাসিক ফি — '+name+' ('+months+' মাস'+(paid<months?', '+(months-paid)+' মাস ফ্রি':'')+')',quantity:paid,unit_price:p.monthly_price});
      const mEl=form.querySelector('[name=months]');if(mEl)mEl.value=months;}
    calc();
  }
  function calc(){
    let sub=0;rowsEl.querySelectorAll('.bill-row').forEach(r=>{
      const line=(+r.querySelector('[data-qty]').value||0)*(+r.querySelector('[data-unit]').value||0);
      r.querySelector('[data-line]').textContent=money(line);sub+=line;});
    const dt=root.querySelector('[data-discount-type]').value,dv=+root.querySelector('[data-discount-value]').value||0;
    const disc=dt==='percent'?Math.floor(sub*Math.min(dv,100)/100):dt==='fixed'?Math.min(dv,sub):0;
    const total=sub-disc,adv=Math.floor(total*(+root.querySelector('[data-advance-percent]').value||0)/100);
    root.querySelector('[data-bill-subtotal]').textContent=money(sub);
    root.querySelector('[data-bill-discount]').textContent='- '+money(disc);
    root.querySelector('[data-bill-total]').textContent=money(total);
    root.querySelector('[data-bill-advance]').textContent=money(adv);
    root.querySelector('[data-bill-due]').textContent=money(total-adv);
  }
  root.querySelectorAll('[data-template]').forEach(b=>b.addEventListener('click',()=>template(b.dataset.template)));
  root.querySelector('[data-add-row]').addEventListener('click',()=>addRow());
  root.querySelectorAll('[data-discount-type],[data-discount-value],[data-advance-percent]')
    .forEach(el=>el.addEventListener('input',calc));
  const initial=@json($initialItems ?? []);
  if(initial.length)initial.forEach(addRow); else template(model()==='monthly'?'monthly3':'lifetime');
  // package/model/client bodlale bill auto refresh
  form.querySelectorAll('[name=product],[name=billing_model],[name=client_id]').forEach(el=>
    el.addEventListener('change',()=>template(model()==='monthly'?'monthly3':'lifetime')));
})();
</script>
