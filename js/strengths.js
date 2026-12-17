import { strengths } from './strengths-data.js';

const el = id => document.getElementById(id);
const modes = {48: 'お手軽診断', 240: 'じっくり診断'};
const firstRow = ['love','creativity','curiosity','gratitude'];
let session, highlights;
const key = count => 'dneko:strengths:v1:' + count;

function node(tag, text, cls) {
  const element = document.createElement(tag);
  element.textContent = text;
  if (cls) element.className = cls;
  return element;
}

function showDetail(s) {
  el('detail-heading').textContent = s.name;
  el('detail-body').textContent = s.detail;
  el('ideas').replaceChildren(...s.tips.map(t => node('li', t)));
  document.querySelector('#garden dialog').showModal();
}

function makeTile(s, rank) {
  const button = node('button','');
  const art = new Image();
  art.loading = 'lazy';
  art.src = 'images/strengths/' + s.id + '.webp';
  art.alt = '';
  button.setAttribute('aria-haspopup','dialog');
  if (rank) button.append(node('span',rank+'位','tag'),art,s.name);
  else {
    const label = node('span', '');
    const parts = {
      leadership: ['リーダー', 'シップ'],
      teamwork: ['チーム', 'ワーク'],
      spirituality: ['スピリ', 'チュアリティ'],
      social_intel: ['社会的', '知性'],
      self_reg: ['自己', '調整力'],
    };
    for (const part of parts[s.id] || [s.name]) label.append(node('span', part));
    button.append(label,art);
  }
  button.onclick = () => showDetail(s);
  return button;
}

function makeRow(s, prefix = '') {
  const button = node('button',prefix + s.name,'item');
  button.append(node('small',s.desc + '　›'));
  button.onclick = () => showDetail(s);
  return button;
}

const catalog = [
  ...firstRow.map(id => strengths.find(s => s.id === id)),
  ...strengths.filter(s => !firstRow.includes(s.id)),
];
el('samples').replaceChildren(...catalog.map(s => makeTile(s)));
el('read').onclick = () => {
  const open = el('experience').hidden;
  el('experience').hidden = !open;
  el('read').setAttribute('aria-expanded',String(open));
  el('read').textContent = open ? '体験を閉じる　−' : '僕の体験を読む　→';
};

// Each index represents one of the ten questions per strength.
const pool = strengths.flatMap(s=>s.qs);
function createSession(count) {
  const order = pool.map((_,i)=>i).filter(i=> count===240 || i%10===0 || i%10===7);
  for (let i=order.length-1; i>0; i--) {
    const j = Math.floor(Math.random()*(i+1));
    [order[i], order[j]] = [order[j], order[i]];
  }
  return {order, answers:[], cursor:0};
}

function restore(count) {
  try {
    const data = JSON.parse(localStorage.getItem(key(count)));
    if (!data) return null;
    const {order,answers,cursor} = data;
    if (Array.isArray(order) && order.length===count && new Set(order).size===count &&
        order.every(i=>Number.isInteger(i) && i>=0 && i<pool.length) &&
        Array.isArray(answers) && answers.length<count && answers.every(v=>[1,2,3,4,5].includes(v)) &&
        Number.isInteger(cursor) && cursor>=0 && cursor<=answers.length) return data;
  } catch { /* Storage may be disabled. */ }
  return null;
}

function save() {
  try {
    localStorage.setItem(key(session.order.length),JSON.stringify(session));
    return true;
  } catch {
    el('pace').textContent='このブラウザでは途中保存ができません。ページを閉じずに続けてください。';
    return false;
  }
}

function refreshChoices() {
  document.querySelectorAll('[data-resume]').forEach(button=>{
    const data=restore(Number(button.dataset.resume));
    button.hidden=!data;
    if (data) button.textContent='続きから（'+(data.cursor+1)+'問目）';
  });
}

function screen(id) {
  for (const view of ['intro','quiz','result']) el(view).hidden = view!==id;
  el('ending').hidden = id==='quiz';
  window.scrollTo(0,0);
}

function start(count, resume) {
  const data=restore(count);
  if (!resume && data && !confirm('この診断の途中データを消して、最初から始めますか？')) return;
  session = (resume && data) || createSession(count);
  el('notice').textContent='';
  el('pace').textContent='自分のペースで、ゆっくりどうぞ。';
  el('mode').textContent=modes[count];
  save();
  screen('quiz');
  ask(true);
}

for (const button of document.querySelectorAll('[data-start],[data-resume]')) {
  button.disabled=false;
  button.onclick=()=>start(Number(button.dataset.start || button.dataset.resume),!!button.dataset.resume);
}
refreshChoices();

function openIntro(hash) {
  if (!el('quiz').hidden) save();
  screen('intro');
  refreshChoices();
  history.replaceState(null,'',hash);
  document.querySelector(hash).scrollIntoView();
}

document.querySelectorAll('#garden a[href^="#"]').forEach(link=>{
  link.addEventListener('click',event=>{
    event.preventDefault();
    openIntro(link.hash);
  });
});

el('pause').onclick=()=>{
  const stored=save();
  if (!stored && !confirm('途中保存ができません。回答を破棄して戻りますか？')) return;
  openIntro('#choose');
  el('notice').textContent=stored?'保存しました。同じブラウザで「続きから」を選んでください。':'';
};

const choices=['とてもそう思う','ややそう思う','どちらともいえない','あまりそう思わない','まったくそう思わない'];
choices.forEach((label,index)=>{
  const button=node('button',label);
  button.onclick=e=>{
    if (e.detail>1) return;
    session.answers[session.cursor++]=5-index;
    if (session.cursor===session.order.length) finish();
    else { save(); ask(); }
  };
  el('answers').append(button);
});
el('back').onclick=()=>{
  if (session.cursor>0) {session.cursor--; save(); ask();}
};

function ask(first=false) {
  const {order,answers,cursor}=session;
  el('counter').textContent='質問 '+(cursor+1)+' / '+order.length;
  el('progress').max=order.length;
  el('progress').value=cursor+1;
  el('question').textContent=pool[order[cursor]];
  el('back').disabled=cursor===0;
  [...el('answers').children].forEach((button,i)=>button.setAttribute('aria-pressed',String(answers[cursor]===5-i)));
  el('question').focus({preventScroll:true});
  if (!first && (el('question').getBoundingClientRect().top<0 || el('answers').getBoundingClientRect().bottom>innerHeight)) {
    el('counter').scrollIntoView({block:'start'});
  }
}

function finish() {
  const {order,answers}=session;
  const scores=strengths.map(()=>0);
  order.forEach((q,i)=>scores[Math.floor(q/10)]+=answers[i]);
  const results=strengths.map((s,i)=>({s,score:scores[i],rank:1+scores.filter(x=>x>scores[i]).length}))
    .sort((a,b)=>b.score-a.score);
  try { localStorage.removeItem(key(order.length)); } catch { /* No persistent storage. */ }
  const first=results[0].s;
  const tied=results[1].rank===1;
  el('title').replaceChildren(...(tied ? ['同率１位の強みがあります'] : ['あなたの強みは「',node('em',first.name),'」です']));
  el('description').textContent=tied?'同じ点数の強みから、自分らしいと感じるものを探してみましょう。':first.desc;
  // Include everyone tied at the cutoff, even when every score is identical.
  highlights=results.filter(r=>r.rank<=5);
  el('rank-label').textContent=highlights.length>5 ? '上位の強み（同順位を含む）' : 'あなたの強み TOP 5';
  if (results.every(r=>r.rank===1)) {
    el('title').textContent='24の強みがすべて同点でした';
    el('rank-label').textContent='24の強み';
    el('tip').textContent='気になる強みを選び、最近その強みを使った場面を思い出してみましょう。';
  }
  el('topfive').replaceChildren(...highlights.map(r=>makeTile(r.s,r.rank)));
  el('ranking').replaceChildren(...results.map(r=>makeRow(r.s,r.rank+'位　')));
  el('ranking').parentElement.open=false;
  if (results.at(-1).rank!==1) el('tip').textContent=tied?'上位の強みを一つ選んで、最近その強みを使った場面を思い出してみませんか？':
    first.id==='love'?'身近な人に、最近やってみたいことを聞いてみませんか？':first.tips[0];
  el('memo').value='';
  el('saved').textContent='';
  screen('result');
  el('title').focus({preventScroll:true});
}

el('download').onclick=async()=>{
  const canvas=document.createElement('canvas');
  const ctx=canvas.getContext('2d');
  const font='bold 40px "M PLUS Rounded 1c",sans-serif';
  ctx.font=font;
  const lines=[];
  for (const paragraph of el('memo').value.trim().split('\n')) {
    let line='';
    for (const ch of paragraph) {
      if (ctx.measureText(line+ch).width>910) {lines.push(line); line='';}
      line+=ch;
    }
    lines.push(line);
  }
  canvas.width=1080;
  const extra=(highlights.length-5)*78;
  canvas.height=1070+extra+lines.length*60;
  ctx.fillStyle='#fffbef';
  ctx.fillRect(0,0,1080,canvas.height);
  ctx.fillStyle='#203e16';
  ctx.font=font;
  ctx.textAlign='center';
  ctx.fillText('デザネコ　｜　'+el('mode').textContent+'の結果',540,88);
  try {
    await el('bloom').decode();
    ctx.drawImage(el('bloom'),0,124,1080,335);
  } catch { /* Keep the text even if the illustration is unavailable. */ }
  highlights.forEach(({rank,s},i)=>ctx.fillText(rank+'位　'+s.name,540,535+78*i));
  ctx.fillStyle='#e5f1c9';
  ctx.fillRect(48,910+extra,984,canvas.height-960-extra);
  ctx.fillStyle='#203e16';
  ctx.fillText('明日からの一歩',540,980+extra);
  lines.forEach((line,i)=>ctx.fillText(line,540,1040+extra+i*60,920));
  const link=node('a','');
  link.download='dneko-strengths.png';
  link.href=canvas.toDataURL('image/png');
  link.click();
  el('saved').textContent='診断結果と記入した内容を画像にまとめました。';
};
