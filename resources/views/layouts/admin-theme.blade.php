<style>
/* ===== Admin theme: Royal Navy #142B4A, Secondary Navy #203F65, White. No other accent colour (status badges, Delete and WhatsApp keep their meaning colours). ===== */
:root{--navy:#142B4A;--navy2:#203F65;--navy-deep:#0E2038;--gold:#203F65;--gold-dark:#142B4A;--white:#FFFFFF;--bg:#F3F5F8;--card:#FFFFFF;--text:#172B4D;--muted:#526174;--line:#DCE2EA;--ok:#16834A;--warn:#D99118;--danger:#D83B43;--wa:#25D366;--shadow:0 4px 18px rgba(20,43,74,.08);
  /* old variable names still used by a few shared pages */
  --green:#142B4A;--green-deep:#0E2038;--gold-ink:#203F65;--gold-light:#C9D3E3;--cream:#F3F5F8;--err:#D83B43}
body.adm{margin:0;background:var(--bg);color:var(--text);font-family:Poppins,system-ui,-apple-system,'Segoe UI',sans-serif;font-size:.95rem;line-height:1.6;overflow-x:hidden}
.adm h1,.adm h2,.adm h3{font-family:'Playfair Display',Georgia,serif;color:var(--navy);line-height:1.25}
.adm *{box-sizing:border-box}
/* ---- shell: sidebar + content ---- */
.adm-shell{display:flex;min-height:100vh}
.adm-side{width:17rem;flex:none;background:var(--navy);color:#fff;position:sticky;top:0;height:100vh;overflow-y:auto;display:flex;flex-direction:column;border-right:1px solid rgba(255,255,255,.25);z-index:60}
.adm-brand{display:flex;align-items:center;gap:.7rem;text-decoration:none;padding:1.1rem 1.2rem;border-bottom:1px solid rgba(255,255,255,.12)}
.adm-brand img{width:40px;height:40px}.adm-brand span{display:flex;flex-direction:column;line-height:1.1}
.adm-brand b{font-family:'Playfair Display',serif;color:#FFFFFF;letter-spacing:.14em;font-size:1.05rem}.adm-brand small{color:#fff;font-size:.62rem;letter-spacing:.4em}
.adm-menu{padding:.6rem .7rem 1rem;flex:1}
.adm-group{margin-top:.9rem}.adm-group>span{display:block;color:#C9D3E3;font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;padding:0 .6rem .3rem;font-weight:600}
.adm-menu a,.adm-menu button.lnk{display:flex;align-items:center;gap:.6rem;width:100%;color:#fff;background:none;border:0;text-decoration:none;font:500 .9rem Poppins,sans-serif;padding:.5rem .7rem;border-radius:.55rem;cursor:pointer;transition:background-color .2s,color .2s;text-align:left}
.adm-menu a svg,.adm-menu button.lnk svg{width:1.1rem;height:1.1rem;flex:none;opacity:.9}
.adm-menu a:hover,.adm-menu button.lnk:hover{background:var(--navy2);color:#fff}
.adm-menu a.on{background:#FFFFFF;color:var(--navy);font-weight:600}.adm-menu a.on svg{opacity:1}
.adm-menu form{margin:0}
.adm-who{padding:.8rem 1.2rem;border-top:1px solid rgba(255,255,255,.12);font-size:.8rem;color:#C9D3E3}.adm-who b{color:#fff;display:block}
.adm-content{flex:1;min-width:0}
.adm-mobilebar{display:none;position:sticky;top:0;z-index:55;background:var(--navy);border-bottom:1px solid rgba(255,255,255,.25);padding:.6rem 1rem;align-items:center;gap:.8rem;color:#fff}
.adm-mobilebar b{font-family:'Playfair Display',serif;color:#FFFFFF;letter-spacing:.1em}
.adm-burger{background:#FFFFFF;border:0;color:var(--navy);border-radius:.45rem;font-size:1.25rem;line-height:1;padding:.3rem .7rem;cursor:pointer;font-weight:700}
.adm-scrim{display:none}
@media(max-width:920px){
  .adm-mobilebar{display:flex}
  .adm-side{position:fixed;left:0;top:0;transform:translateX(-105%);transition:transform .25s;width:min(18rem,85vw);box-shadow:0 0 30px rgba(0,0,0,.4)}
  .adm-side.open{transform:none}
  .adm-scrim.open{display:block;position:fixed;inset:0;background:rgba(14,32,56,.55);z-index:58}
}
.adm-main{padding:0 0 3rem}
.adm-page{max-width:76rem;margin:0 auto;padding:1.4rem 1.2rem}
.adm-title{margin:0 0 1rem;font-size:1.7rem}
.adm-sub{margin:-.6rem 0 1rem;color:var(--muted)}
.adm-flash{margin:0 0 1rem;padding:.75rem 1rem;border-radius:.6rem;font-size:.92rem;display:flex;gap:.8rem;align-items:flex-start;justify-content:space-between;border:1px solid}
.adm-flash.ok{background:#E8EDF4;border-color:#B8C6DA;color:var(--navy)}.adm-flash.err{background:#FBE7E8;border-color:#F0B3B6;color:#9B1C23}
.adm-flash button{background:none;border:0;cursor:pointer;font-size:1.2rem;line-height:1;color:inherit}
.adm-flashwrap{max-width:76rem;margin:0 auto;padding:1.2rem 1.2rem 0}
.adm-card{background:var(--card);border:1px solid var(--line);border-top:3px solid var(--gold);border-radius:.8rem;padding:1.1rem 1.2rem;box-shadow:var(--shadow);margin-bottom:1.1rem}
.adm-card>h2,.adm-card>h3{margin:0 0 .7rem;font-size:1.15rem}
.adm-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(11rem,1fr));gap:.85rem;margin-bottom:1.1rem}
.adm-stat{display:block;text-decoration:none;background:var(--navy);color:#fff;border:1px solid var(--navy);border-bottom:4px solid #FFFFFF;border-radius:.8rem;padding:.9rem 1rem;box-shadow:var(--shadow);cursor:pointer;transition:transform .15s,background-color .2s}
.adm-stat small{display:block;color:#C9D3E3;font-size:.78rem}.adm-stat b{font-family:'Playfair Display',serif;font-size:2rem;color:#fff;line-height:1.2}
.adm-stat:hover{background:var(--navy2);transform:translateY(-2px);color:#fff}
.adm-tablewrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.adm table{width:100%;border-collapse:collapse}
.adm th{background:var(--navy);color:#fff;font-weight:500;text-align:left;padding:.6rem .75rem;font-size:.8rem;white-space:nowrap}
.adm th a{color:#fff;text-decoration:none}.adm th a:hover{color:#C9D3E3}
.adm td{padding:.6rem .75rem;border-bottom:1px solid var(--line);vertical-align:top;color:var(--text)}
.adm tbody tr:hover td,.adm table tr:hover td{background:#F3F5F8}
.adm a{color:var(--navy2);text-decoration:underline;text-decoration-color:rgba(32,63,101,.35);text-underline-offset:2px;cursor:pointer}.adm a:hover{color:var(--navy);text-decoration-color:var(--gold)}
.adm a.btn,.adm-menu a,.adm-stat,.adm-brand,.adm-pager a{text-decoration:none}
.badge{display:inline-block;padding:.12rem .65rem;border-radius:9999px;font-size:.72rem;font-weight:600;background:#E8EDF4;color:var(--navy2);white-space:nowrap}
.badge.s-new_request{background:#FFFFFF;color:var(--navy);border:1px solid var(--navy)}.badge.s-under_review{background:#E1EAF7;color:#1B3F73}.badge.s-quotation_sent{background:#C9D3E3;color:var(--navy)}
.badge.s-confirmed,.badge.s-in_preparation,.badge.ok{background:var(--navy2);color:#fff}.badge.s-completed{background:var(--navy);color:#fff}
.badge.s-cancelled,.badge.s-rejected,.badge.bad{background:#FBE3E4;color:#9B1C23}.badge.s-awaiting_customer,.badge.s-awaiting_payment,.badge.warn{background:#E1EAF7;color:var(--navy)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;border:1px solid var(--navy);background:var(--navy);color:#fff;font:600 .86rem Poppins,sans-serif;padding:.5rem 1.15rem;border-radius:.6rem;cursor:pointer;transition:background-color .2s,color .2s,transform .1s,box-shadow .2s;text-decoration:none;line-height:1.3}
.btn:hover{background:var(--navy2);border-color:var(--navy2);color:#fff;box-shadow:0 3px 10px rgba(20,43,74,.2)}.btn:active{transform:translateY(1px)}
.btn.navy,.btn.green{background:var(--navy);border-color:var(--navy);color:#fff}.btn.navy:hover,.btn.green:hover{background:var(--navy2);border-color:var(--navy2);color:#fff}
.btn.outline{background:#fff;color:var(--navy);border-color:var(--navy)}.btn.outline:hover{background:var(--navy);color:#fff}
.btn.danger{background:var(--danger);border-color:var(--danger);color:#fff}.btn.danger:hover{background:#B52F36;border-color:#B52F36;color:#fff}
.btn.ok{background:var(--navy);border-color:var(--navy);color:#fff}.btn.ok:hover{background:var(--navy2);color:#fff}
.btn.wa{background:var(--wa);border-color:var(--wa);color:#fff}.btn.wa:hover{background:#1EBE5B;border-color:#1EBE5B;color:#fff}
.btn.sm{padding:.3rem .75rem;font-size:.78rem}.btn[disabled],.btn.loading{opacity:.55;cursor:not-allowed;pointer-events:none}
.ico{display:inline-flex;align-items:center;justify-content:center;width:2.1rem;height:2.1rem;border-radius:.5rem;background:var(--navy);color:#fff;cursor:pointer;border:0;text-decoration:none}.ico:hover{background:var(--navy2);color:#fff}.ico svg{width:1.1rem;height:1.1rem}
.adm input[type=text],.adm input[type=number],.adm input[type=date],.adm input[type=time],.adm input[type=email],.adm input[type=url],.adm input[type=search],.adm input[type=password],.adm input:not([type]),.adm select,.adm textarea{width:100%;background:#fff;color:var(--text);border:1px solid #C9D2DE;border-radius:.55rem;padding:.55rem .75rem;font:inherit}
.adm input[type=file]{width:100%;padding:.4rem;border:1px dashed #C9D2DE;border-radius:.55rem;background:#fff}
.adm input[type=checkbox],.adm input[type=radio]{accent-color:var(--navy);width:1.05rem;height:1.05rem}
.adm input:focus,.adm select:focus,.adm textarea:focus{outline:2px solid var(--gold);outline-offset:1px;border-color:var(--gold)}
.adm input[disabled]{background:#EEF1F5;color:var(--muted)}
.adm label.f{display:block;font-size:.8rem;color:var(--muted);margin-bottom:.25rem;font-weight:500}
.adm label.chk{display:flex;gap:.5rem;align-items:center;cursor:pointer}
.adm-grid{display:grid;gap:.9rem}.adm-grid.c2{grid-template-columns:repeat(auto-fit,minmax(min(100%,19rem),1fr))}.adm-grid.c3{grid-template-columns:repeat(auto-fit,minmax(min(100%,12rem),1fr))}
.adm-actions{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center}.adm-actions form{margin:0}
.adm-filter{display:grid;grid-template-columns:repeat(auto-fit,minmax(9.5rem,1fr));gap:.7rem;align-items:end}
.adm .muted{color:var(--muted);font-size:.84rem}.adm .err{color:var(--danger);font-size:.85rem}
.adm-kv{display:grid;grid-template-columns:9rem 1fr;gap:.3rem .8rem;margin:0}.adm-kv dt{color:var(--muted);font-size:.82rem}.adm-kv dd{margin:0;overflow-wrap:anywhere}
@media(max-width:560px){.adm-kv{grid-template-columns:1fr}.adm-kv dt{margin-top:.45rem}.adm-page{padding:1rem .8rem}.adm-title{font-size:1.4rem}}
.adm-bar{height:.55rem;border-radius:9999px;background:#E8EDF4;overflow:hidden}.adm-bar i{display:block;height:100%;background:var(--gold)}
.adm-row{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;border-top:1px solid var(--line);padding:.55rem 0}.adm-row:first-of-type{border-top:0}
.adm-pager{display:flex;flex-wrap:wrap;gap:.35rem;justify-content:center;margin-top:1rem}
.adm-pager a,.adm-pager span{min-width:2.1rem;text-align:center;padding:.3rem .65rem;border-radius:.45rem;border:1px solid var(--line);background:#fff;color:var(--navy);font-size:.85rem}
.adm-pager a:hover{background:var(--navy);color:#fff}.adm-pager .cur{background:var(--navy);color:#fff;border-color:var(--navy)}.adm-pager .off{opacity:.45}
/* calendar */
.cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:.6rem;overflow:hidden}
.cal .h{background:var(--navy);color:#fff;text-align:center;font-size:.75rem;padding:.4rem 0;font-weight:600}
.cal .d{background:#fff;min-height:5.6rem;padding:.25rem .35rem;font-size:.75rem}.cal .d.out{background:#F3F5F8;color:#9AA7B8}.cal .d.today{box-shadow:inset 0 0 0 2px var(--navy2)}.cal .d.blk{background:#FBE7E8}
.cal .d b{display:block;color:var(--navy)}.cal .ev{display:block;margin-top:.15rem;padding:.08rem .3rem;border-radius:.3rem;font-size:.7rem;line-height:1.25;text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cal .ev.s-confirmed,.cal .ev.s-in_preparation{background:var(--navy);color:#fff}.cal .ev.s-completed{background:var(--navy2);color:#fff}.cal .ev.o{background:#E8EDF4;color:var(--navy);border:1px solid #B8C6DA}
@media(max-width:700px){.cal .d{min-height:3.6rem;padding:.15rem}.cal .ev{font-size:.6rem}}
/* link colours must not override buttons, sidebar, stat cards or pager (higher specificity than ".adm a") */
.adm a.btn,.adm a.btn:hover{color:#fff}
.adm a.btn.navy,.adm a.btn.green,.adm a.btn.danger,.adm a.btn.ok,.adm a.btn.wa,.adm a.btn.navy:hover,.adm a.btn.green:hover,.adm a.btn.danger:hover,.adm a.btn.ok:hover,.adm a.btn.wa:hover{color:#fff}
.adm a.btn.outline{color:var(--navy)}.adm a.btn.outline:hover{color:#fff}
.adm a.ico,.adm a.ico:hover{color:#fff}
.adm .adm-menu a,.adm .adm-menu a:hover{color:#fff}.adm .adm-menu a.on,.adm .adm-menu a.on:hover{color:var(--navy)}
.adm .adm-brand,.adm .adm-brand:hover{color:#fff}
.adm a.adm-stat,.adm a.adm-stat:hover{color:#fff}
.adm .adm-pager a{color:var(--navy)}.adm .adm-pager a:hover{color:#fff}
.adm .cal a.ev.s-confirmed,.adm .cal a.ev.s-in_preparation,.adm .cal a.ev.s-completed{color:#fff}.adm .cal a.ev.o{color:var(--navy)}
/* Breeze pages (profile) still use stock utility classes */
.text-indigo-600,.text-indigo-500{color:var(--navy)!important}.focus\:ring-indigo-500:focus{--tw-ring-color:var(--gold)!important}.focus\:border-indigo-500:focus{border-color:var(--gold)!important}
.border-indigo-400{border-color:var(--gold)!important}.bg-indigo-600{background:var(--navy)!important}.bg-gray-800{background:var(--navy)!important}
</style>
