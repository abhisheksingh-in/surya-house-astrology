const form=document.querySelector('form');
if(form && location.protocol!=='file:'){
 const statusBox=document.querySelector('[role=status]'),field=form.elements;
 const item=document.querySelector('#item'),fee=document.querySelector('#fee');
 const help=' Email abhi@careertree.in for help.';
 async function start(){
  const settings=await (await fetch('request.php',{cache:'no-store'})).json();
  if(!settings.ready) return statusBox.textContent='Online requests are currently closed.'+help;
  statusBox.textContent='';
  if(!item){
   field.dob.max=settings.today;
   field.date.min=settings.today;
   field.unknown.onchange=()=>field.time.disabled=field.unknown.checked;
   field.unknown.onchange();
   fee.textContent='Consultation fee · ₹'+settings.reading;
   form.hidden=false;
  }else{
   if(new URLSearchParams(location.search).get('item')==='sun')item.value='sun';
   const qr=document.querySelector('#qr'),img=qr.querySelector('img');
   item.onchange=()=>{
    const pdf=item.value==='sun',price=settings[item.value];
    field.booking.disabled=document.querySelector('#ref').hidden=pdf;
    form.hidden=qr.hidden=true;
    statusBox.textContent='';
    if(!price||!settings.payee){
     fee.textContent=pdf?'Direct PDF orders are closed. Please use the Amazon link on the Books page.':'QR payments are currently closed.'+help;return;
    }
    fee.textContent=(pdf?'Direct PDF by email':'Only pay after your date is agreed by email')+' · ₹'+price+' · Payee: '+settings.payee;
    img.onload=()=>{if(settings[item.value])form.hidden=qr.hidden=false};
    img.onerror=()=>statusBox.textContent='QR unavailable. Please do not pay.'+help;
    img.src='paytm.png';
   };
   item.onchange();
  }
  form.onsubmit=async event=>{
   event.preventDefault();
   const body=new FormData(form);
   body.set('item',item?item.value:'booking');
   body.set('token',settings.token);
   const button=form.querySelector('button');
   button.disabled=true;
   if(item)item.disabled=true;
   statusBox.textContent='Sending…';
   try{
    const result=await (await fetch('request.php',{method:'POST',body})).json();
    if(!result.id){statusBox.textContent=result.error+help;return}
    form.reset();form.hidden=true;
    if(item)document.querySelector('#qr').hidden=true;
    statusBox.textContent='Save your request ID '+result.id+'. '+(item?'Payment reference received for manual review. Do not pay again.':'Please wait for a reply by email before paying.');
    statusBox.scrollIntoView({block:'center'});
   }catch{statusBox.textContent='Receipt uncertain. Please check by email before retrying.'+help}
   finally{button.disabled=false;if(item)item.disabled=false}
  };
 }
 start().catch(()=>statusBox.textContent='The form is unavailable.'+help);
}
