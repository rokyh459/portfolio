// Render the lake at night (default) or in daylight (--day).
const day=process.argv.includes('--day');
const shore=day?[14,61,74]:[4,7,17];
const fs=require('fs'),z=require('zlib');
const W=2400,H=1200,buf=Buffer.alloc((W*3+1)*H);
let seed=117;
const rand=()=> (seed=seed*16807%2147483647)/2147483647;
const noise=Array.from({length:65536},rand);
const {abs,sin,cos,exp,hypot,floor,pow}=Math;
const mix=(a,b,t)=>a+(b-a)*t;
function n(x){
 let i=floor(x);return mix(noise[i&65535],noise[(i+1)&65535],x-i)-.5;
}
function fb(x){
 let t=0;
 for(let i=0;i<10;i++)t+=n(x*2**i+321*i)*.57**i;
 return t;
}
const blend=(a,b,t)=>a.map((v,i)=>mix(v,b[i],Math.min(1,Math.max(0,t))));
const put=(x,y,c)=>{
 const i=y*(W*3+1)+1+x*3;
 const grain=(rand()-.5)*5;
 for(let j=0;j<3;j++)buf[i+j]=Math.min(255,Math.max(0,c[j]+grain));
}
const moon=1760;
function daylight(x,y,d){
  let c=blend([86,172,242],[255,238,196],(y/680)**1.4);
  const cloud=fb(x/270+fb(y/100)*.32)+.6*fb(y/85+x/350)+.2*fb(y/30);
  c=blend(c,[255,255,252],(cloud-.08)*1.5*exp(-(((y-360)/260)**2)));
  c=blend(c,[255,234,154],.92*exp(-Math.max(0,d-99)/135));
  return d<100?[255,255,240]:c;
}
for(let x=0;x<W;x++){
 let ridges=[665,710,790,860,921].map((v,j)=>{
   let d=x-moon;
   return v-abs(d)*[.16,.23,.32,.42,.47][j]+fb(x/310+47*j)*[125,120,150,124,95][j]+(j%2?85:-85)*sin(d/236);
 });
 for(let y=0;y<H;y++){
   const d=hypot(x-moon,y-440);
   let c=blend([3,6,19],[54,92,223],(y/665)**2);
   c=blend(c,[184,147,255],exp(-(((y-665)/96)**2))*.85);
   c=blend(c,[115,164,255],exp(-d/345));
   c=blend(c,[208,233,255],.86*exp(-Math.max(0,d-136)/79));
   if(d<137)c=blend([252,253,255],[157,198,255],(y-300)/320+fb(x/90+y/29)*.045);
   if(rand()<.0017 && d>138)c=blend(c,[236,244,255],rand());
   if(day)c=daylight(x,y,d);
   for(let j=0;j<5;j++){
     let h=y-ridges[j];
     if(h<0)continue;
     let haze=exp(-abs(y-(825+j*39))/95);
     let light=(.55+fb((x+Math.sign(x-moon)*h*.61)/80+100*j)*.45)*exp(-h/130);
     c=blend([[53,72,160],[30,48,122],[12,25,75],[6,13,44],[4,8,21]][j],[124,159,255],(.32*light+.52*haze)*(1-j*.225));
     if(day)c=blend([[134,172,198],[82,139,170],[43,115,145],[23,97,111],[15,75,88]][j],[242,253,231],(.45*light+.42*haze)*(1-j*.16));
   }
   if(y>=932){
     const a=(y-932)/268;
     const ripple=n(x/(8+42*a)+y*301)+.26*n(x/5+y*15);
     c=blend([5,10,28],[76,115,220],exp(-abs(x-moon)/420)*(1-a)*(.65+ripple*.6));
     c=blend(c,[195,220,255],exp(-abs(x-moon+ripple*150)/(50+a*190))*(1-a)*(.38+ripple));
     if(day)c=blend([61,158,184],[255,247,212],.42+ripple*.6);
   }
   put(x,y,c);
 }
}
for(let x=0;x<W;x++){
 const ground=1140-abs(x-moon)*.48+fb(x/200)*45;
 const t=rand()**5*(abs(x-moon)*.24+18);
 for(let i=0;i<t;i++){
   let w=i*(.02+rand()*.14);
   for(let j=-floor(w);j<=w;j++)if(x+j>=0&&x+j<W)put(x+j,floor(ground-t+i),shore);
 }
 for(let y=floor(ground);y<H;y++)put(x,y,shore);
}
function int(v){let b=Buffer.alloc(4);b.writeUInt32BE(v);return b}
function chunk(type,data){
 let b=Buffer.concat([Buffer.from(type),data]);
 return Buffer.concat([int(data.length),b,int(z.crc32(b))]);
}
fs.writeFileSync(day?'assets/day.png':'assets/sky.png',Buffer.concat([Buffer.from('89504e470d0a1a0a','hex'),chunk('IHDR',Buffer.concat([int(W),int(H),Buffer.from([8,2,0,0,0])])),chunk('IDAT',z.deflateSync(buf)),chunk('IEND',Buffer.alloc(0))]));
