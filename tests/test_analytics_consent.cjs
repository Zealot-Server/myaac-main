const fs=require('fs'),vm=require('vm'),assert=require('assert');
const code=fs.readFileSync('tools/js/zealot-analytics.js','utf8');
function run(saved,host='www.zealot.website') {
 let scripts=[],elements=[],values={'zealot.analytics-consent':saved};
 const make=(tag)=>({tag,style:{},children:[],setAttribute(){},appendChild(n){this.children.push(n)}});
 let document={currentScript:{getAttribute:()=> 'G-VW890MBQTD'},documentElement:{lang:'en'},title:'Zealot',referrer:'https://search.example/search?q=private',querySelector:()=>({href:'https://www.zealot.website/'}),createElement:make,head:{appendChild:x=>scripts.push(x)},body:{appendChild:x=>elements.push(x)}};
 let window={location:{hostname:host,origin:'https://'+host,reload(){this.reloaded=true}}};
 const localStorage={getItem:k=>values[k]||null,setItem:(k,v)=>values[k]=v};
 vm.runInNewContext(code,{document,window,localStorage,URL,encodeURIComponent});
 return {scripts,elements,values,window};
}
let initial=run(null); assert.equal(initial.scripts.length,0); assert.equal(initial.elements[0].hidden,false); initial.elements[0].children.find(e=>e.tag==='button').onclick(); assert.equal(initial.scripts.length,1); assert.equal(initial.values['zealot.analytics-consent'],'yes');
let events=initial.window.dataLayer; let page=[...events].find(e=>e[0]==='event'); assert.equal(page[2].page_location,'https://www.zealot.website/'); assert.equal(page[2].page_referrer,'https://search.example/');
let declined=run('no'); assert.equal(declined.scripts.length,0); let yes=run('yes','zealot.website'); assert.equal(yes.scripts.length,1); console.log('Consent, private referrer removal, and both site hosts validated');
