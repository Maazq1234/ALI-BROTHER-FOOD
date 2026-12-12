<style>
/* ===== Admin theme (FINAL): Deep Navy #142B4A, White #FFFFFF, Champagne Gold #C5A46D. Nothing else.
       Functional exceptions only: red for Delete/error messages, WhatsApp green on WhatsApp buttons. ===== */
:root{--navy:#142B4A;--white:#FFFFFF;--gold:#C5A46D;--text:#142B4A;--muted:rgba(20,43,74,.75);--line:rgba(20,43,74,.14);--gold-line:rgba(197,164,109,.55);--danger:#B42318;--wa:#25D366;
  --shadow:0 3px 14px rgba(20,43,74,.08);
  /* old names used by a few shared pages */
  --navy2:#142B4A;--navy-deep:#142B4A;--green:#142B4A;--green-deep:#142B4A;--gold-ink:#142B4A;--gold-dark:#142B4A;--gold-light:#C5A46D;--cream:#FFFFFF;--bg:#FFFFFF;--err:#B42318;--ok:#142B4A}
body.adm{margin:0;background:#FFFFFF;color:var(--navy);font-family:Poppins,system-ui,-apple-system,'Segoe UI',sans-serif;font-size:.95rem;line-height:1.6;overflow-x:hidden}
.adm h1,.adm h2,.adm h3{font-family:'Playfair Display',Georgia,serif;color:var(--navy);line-height:1.25}
.adm *{box-sizing:border-box}
/* ---- shell: sidebar + content ---- */
.adm-shell{display:flex;min-height:100vh}
.adm-side{width:17rem;flex:none;background:var(--navy);color:#fff;position:sticky;top:0;height:100vh;overflow-y:auto;display:flex;flex-direction:column;border-right:3px solid var(--gold);z-index:60}
.adm-brand{display:flex;align-items:center;gap:.7rem;text-decoration:none;padding:1.1rem 1.2rem;border-bottom:1px solid var(--gold-line)}
.adm-brand img{width:40px;height:40px}.adm-brand span{display:flex;flex-direction:column;line-height:1.1}
.adm-brand b{font-family:'Playfair Display',serif;color:#fff;letter-spacing:.14em;font-size:1.05rem}.adm-brand small{color:#fff;font-size:.62rem;letter-spacing:.4em}
.adm-menu{padding:.6rem .7rem 1rem;flex:1}
.adm-group{margin-top:.9rem}.adm-group>span{display:block;color:var(--gold);font-size:.66rem;letter-spacing:.2em;text-transform:uppercase;padding:0 .6rem .3rem;font-weight:600}
.adm-menu a,.adm-menu button.lnk{display:flex;align-items:center;gap:.6rem;width:100%;color:#fff;background:none;border:0;text-decoration:none;font:500 .9rem Poppins,sans-serif;padding:.5rem .7rem;border-radius:.55rem;cursor:pointer;transition:background-color .2s,color .2s;text-align:left}
.adm-menu a svg,.adm-menu button.lnk svg{width:1.1rem;height:1.1rem;flex:none}
.adm-menu a:hover,.adm-menu button.lnk:hover{background:rgba(197,164,109,.22);color:#fff}
.adm-menu a.on{background:var(--gold);color:var(--navy);font-weight:600}
.adm-menu form{margin:0}
.adm-who{padding:.8rem 1.2rem;border-top:1px solid var(--gold-line);font-size:.8rem;color:#fff}.adm-who b{color:#fff;display:block}
.adm-content{flex:1;min-width:0}
.adm-mobilebar{display:none;position:sticky;top:0;z-index:55;background:var(--navy);border-bottom:3px solid var(--gold);padding:.6rem 1rem;align-items:center;gap:.8rem;color:#fff}
.adm-mobilebar b{font-family:'Playfair Display',serif;color:#fff;letter-spacing:.1em}
.adm-burger{background:var(--gold);border:0;color:var(--navy);border-radius:.45rem;font-size:1.25rem;line-height:1;padding:.3rem .7rem;cursor:pointer;font-weight:700}
.adm-scrim{display:none}
@media(max-width:920px){
  .adm-mobilebar{display:flex}
  .adm-side{position:fixed;left:0;top:0;transform:translateX(-105%);transition:transform .25s;width:min(18rem,85vw);box-shadow:0 0 30px rgba(0,0,0,.4)}
  .adm-side.open{transform:none}
  .adm-scrim.open{display:block;position:fixed;inset:0;background:rgba(20,43,74,.6);z-index:58}
}
.adm-main{padding:0 0 3rem}
.adm-page{max-width:76rem;margin:0 auto;padding:1.4rem 1.2rem}
.adm-title{margin:0 0 1rem;font-size:1.7rem}
.adm-sub{margin:-.6rem 0 1rem;color:var(--muted)}
.adm-flash{margin:0 0 1rem;padding:.75rem 1rem;border-radius:.6rem;font-size:.92rem;display:flex;gap:.8rem;align-items:flex-start;justify-content:space-between;border:1px solid}
.adm-flash.ok{background:#fff;border-color:var(--gold);border-left-width:5px;color:var(--navy)}.adm-flash.err{background:#fff;border-color:var(--danger);border-left-width:5px;color:var(--danger)}
.adm-flash button{background:none;border:0;cursor:pointer;font-size:1.2rem;line-height:1;color:inherit}
.adm-flashwrap{max-width:76rem;margin:0 auto;padding:1.2rem 1.2rem 0}
.adm-card{background:#fff;border:1px solid var(--line);border-top:3px solid var(--gold);border-radius:.8rem;padding:1.1rem 1.2rem;box-shadow:var(--shadow);margin-bottom:1.1rem}
.adm-card>h2,.adm-card>h3{margin:0 0 .7rem;font-size:1.15rem}
.adm-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(11rem,1fr));gap:.85rem;margin-bottom:1.1rem}
.adm-stat{display:block;text-decoration:none;background:var(--navy);color:#fff;border:1px solid var(--navy);border-bottom:4px solid var(--gold);border-radius:.8rem;padding:.9rem 1rem;box-shadow:var(--shadow);cursor:pointer;transition:transform .15s,box-shadow .2s}
.adm-stat small{display:block;color:#fff;font-size:.78rem}.adm-stat b{font-family:'Playfair Display',serif;font-size:2rem;color:#fff;line-height:1.2}
.adm-stat:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(20,43,74,.3);color:#fff}
.adm-tablewrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
.adm table{width:100%;border-collapse:collapse;background:#fff}
.adm th{background:var(--navy);color:#fff;font-weight:500;text-align:left;padding:.6rem .75rem;font-size:.8rem;white-space:nowrap}
.adm th a{color:#fff;text-decoration:none}.adm th a:hover{color:var(--gold)}
.adm td{padding:.6rem .75rem;border-bottom:1px solid var(--line);vertical-align:top;color:var(--navy);background:#fff}
.adm tbody tr:hover td,.adm table tr:hover td{background:rgba(197,164,109,.12)}
.adm a{color:var(--navy);text-decoration:underline;text-decoration-color:var(--gold);text-underline-offset:3px;cursor:pointer}.adm a:hover{color:var(--navy);text-decoration-thickness:2px}
.adm a.btn,.adm-menu a,.adm-stat,.adm-brand,.adm-pager a,.ico{text-decoration:none}
.badge{display:inline-block;padding:.12rem .65rem;border-radius:9999px;font-size:.72rem;font-weight:600;background:#fff;color:var(--navy);border:1px solid var(--navy);white-space:nowrap}
.badge.s-new_request{background:#fff;color:var(--navy);border:1px solid var(--navy)}.badge.s-under_review{background:#fff;color:var(--navy);border:1px solid var(--gold);box-shadow:inset 0 0 0 1px var(--gold)}
.badge.s-quotation_sent{background:var(--gold);color:var(--navy);border-color:var(--gold)}
.badge.s-confirmed,.badge.s-in_preparation,.badge.ok{background:var(--navy);color:#fff;border-color:var(--navy)}.badge.s-completed{background:var(--navy);color:var(--gold);border-color:var(--gold)}
.badge.s-cancelled,.badge.s-rejected,.badge.bad{background:#fff;color:var(--navy);border:1px dashed var(--navy);opacity:.75}.badge.s-awaiting_customer,.badge.s-awaiting_payment,.badge.warn{background:var(--gold);color:var(--navy);border-color:var(--gold)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;border:1px solid var(--gold);background:var(--gold);color:var(--navy);font:600 .86rem Poppins,sans-serif;padding:.5rem 1.15rem;border-radius:.6rem;cursor:pointer;transition:background-color .2s,color .2s,border-color .2s,transform .1s,box-shadow .2s;text-decoration:none;line-height:1.3}
.btn:hover{background:var(--navy);border-color:var(--navy);color:#fff;box-shadow:0 3px 10px rgba(20,43,74,.25)}.btn:active{transform:translateY(1px)}
.btn.navy,.btn.green{background:var(--navy);border-color:var(--navy);color:#fff}.btn.navy:hover,.btn.green:hover{background:var(--gold);border-color:var(--gold);color:var(--navy)}
.btn.ok{background:var(--gold);border-color:var(--gold);color:var(--navy)}.btn.ok:hover{background:var(--navy);border-color:var(--navy);color:#fff}
.btn.outline{background:#fff;color:var(--navy);border-color:var(--navy)}.btn.outline:hover{background:var(--navy);color:#fff}
.btn.danger{background:var(--danger);border-color:var(--danger);color:#fff}.btn.danger:hover{background:#fff;color:var(--danger)}
.btn.wa{background:var(--wa);border-color:var(--wa);color:#fff}.btn.wa:hover{background:#1EBE5B;border-color:#1EBE5B;color:#fff}
.btn.sm{padding:.3rem .75rem;font-size:.78rem}.btn[disabled],.btn.loading{opacity:.55;cursor:not-allowed;pointer-events:none}
.ico{display:inline-flex;align-items:center;justify-content:center;width:2.1rem;height:2.1rem;border-radius:.5rem;background:var(--navy);color:#fff;cursor:pointer;border:0}.ico:hover{background:var(--gold);color:var(--navy)}.ico svg{width:1.1rem;height:1.1rem}
/* link colours must not override the button / sidebar / stat-card / pager colours (".adm a" is more specific than ".btn") */
.adm a.btn,.adm a.btn:hover{color:var(--navy)}.adm a.btn:hover{color:#fff}
.adm a.btn.navy,.adm a.btn.green,.adm a.btn.danger,.adm a.btn.wa{color:#fff}.adm a.btn.navy:hover,.adm a.btn.green:hover{color:var(--navy)}
.adm a.btn.danger:hover{color:var(--danger)}.adm a.btn.wa:hover{color:#fff}
.adm a.btn.ok{color:var(--navy)}.adm a.btn.ok:hover{color:#fff}
.adm a.btn.outline{color:var(--navy)}.adm a.btn.outline:hover{color:#fff}
.adm a.ico{color:#fff}.adm a.ico:hover{color:var(--navy)}
.adm .adm-menu a,.adm .adm-menu a:hover{color:#fff}.adm .adm-menu a.on,.adm .adm-menu a.on:hover{color:var(--navy)}
.adm .adm-brand,.adm .adm-brand:hover{color:#fff}
.adm a.adm-stat,.adm a.adm-stat:hover{color:#fff}
.adm .adm-pager a{color:var(--navy)}.adm .adm-pager a:hover{color:var(--navy);background:var(--gold)}
.adm input[type=text],.adm input[type=number],.adm input[type=date],.adm input[type=time],.adm input[type=email],.adm input[type=url],.adm input[type=search],.adm input[type=password],.adm input:not([type]),.adm select,.adm textarea{width:100%;background:#fff;color:var(--navy);border:1px solid rgba(20,43,74,.35);border-radius:.55rem;padding:.55rem .75rem;font:inherit}
.adm input[type=file]{width:100%;padding:.4rem;border:1px dashed rgba(20,43,74,.4);border-radius:.55rem;background:#fff;color:var(--navy)}
.adm input[type=checkbox],.adm input[type=radio]{accent-color:var(--navy);width:1.05rem;height:1.05rem}
.adm input:focus,.adm select:focus,.adm textarea:focus{outline:2px solid var(--gold);outline-offset:1px;border-color:var(--gold)}
.adm input[disabled]{background:rgba(20,43,74,.06);color:var(--muted)}
.adm label.f{display:block;font-size:.8rem;color:var(--navy);margin-bottom:.25rem;font-weight:500}
.adm label.chk{display:flex;gap:.5rem;align-items:center;cursor:pointer}
.adm-grid{display:grid;gap:.9rem}.adm-grid.c2{grid-template-columns:repeat(auto-fit,minmax(min(100%,19rem),1fr))}.adm-grid.c3{grid-template-columns:repeat(auto-fit,minmax(min(100%,12rem),1fr))}
.adm-actions{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center}.adm-actions form{margin:0}
.adm-filter{display:grid;grid-template-columns:repeat(auto-fit,minmax(9.5rem,1fr));gap:.7rem;align-items:end}
.adm .muted{color:var(--muted);font-size:.84rem}.adm .err{color:var(--danger);font-size:.85rem}
.adm-kv{display:grid;grid-template-columns:9rem 1fr;gap:.3rem .8rem;margin:0}.adm-kv dt{color:var(--muted);font-size:.82rem}.adm-kv dd{margin:0;overflow-wrap:anywhere;color:var(--navy)}
@media(max-width:560px){.adm-kv{grid-template-columns:1fr}.adm-kv dt{margin-top:.45rem}.adm-page{padding:1rem .8rem}.adm-title{font-size:1.4rem}}
.adm-bar{height:.55rem;border-radius:9999px;background:rgba(20,43,74,.12);overflow:hidden}.adm-bar i{display:block;height:100%;background:var(--gold)}
.adm-row{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;border-top:1px solid var(--line);padding:.55rem 0}.adm-row:first-of-type{border-top:0}
.adm-pager{display:flex;flex-wrap:wrap;gap:.35rem;justify-content:center;margin-top:1rem}
.adm-pager a,.adm-pager span{min-width:2.1rem;text-align:center;padding:.3rem .65rem;border-radius:.45rem;border:1px solid var(--line);background:#fff;color:var(--navy);font-size:.85rem}
.adm-pager .cur{background:var(--navy);color:#fff;border-color:var(--navy)}.adm-pager .off{opacity:.45}
/* calendar */
.cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:.6rem;overflow:hidden}
.cal .h{background:var(--navy);color:#fff;text-align:center;font-size:.75rem;padding:.4rem 0;font-weight:600}
.cal .d{background:#fff;min-height:5.6rem;padding:.25rem .35rem;font-size:.75rem}.cal .d.out{background:rgba(20,43,74,.05);color:rgba(20,43,74,.45)}.cal .d.today{box-shadow:inset 0 0 0 2px var(--gold)}.cal .d.blk{background:rgba(197,164,109,.22)}
.cal .d b{display:block;color:var(--navy)}.cal .ev{display:block;margin-top:.15rem;padding:.08rem .3rem;border-radius:.3rem;font-size:.7rem;line-height:1.25;text-decoration:none;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cal .ev.s-confirmed,.cal .ev.s-in_preparation{background:var(--navy);color:#fff}.cal .ev.s-completed{background:var(--navy);color:var(--gold);border:1px solid var(--gold)}.cal .ev.o{background:var(--gold);color:var(--navy)}
.adm .cal a.ev.s-confirmed,.adm .cal a.ev.s-in_preparation{color:#fff}.adm .cal a.ev.s-completed{color:var(--gold)}.adm .cal a.ev.o{color:var(--navy)}
@media(max-width:700px){.cal .d{min-height:3.6rem;padding:.15rem}.cal .ev{font-size:.6rem}}
/* Breeze pages (profile) still use stock utility classes */
.text-indigo-600,.text-indigo-500{color:var(--navy)!important}.focus\:ring-indigo-500:focus{--tw-ring-color:var(--gold)!important}.focus\:border-indigo-500:focus{border-color:var(--gold)!important}
.border-indigo-400{border-color:var(--gold)!important}.bg-indigo-600{background:var(--navy)!important}.bg-gray-800{background:var(--navy)!important}
</style>
