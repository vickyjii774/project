function showToast(msg){
const toast = document.createElement('div');
toast.className = 'toast-msg';
toast.innerText = msg;
document.body.appendChild(toast);
setTimeout(()=>toast.remove(),3000);
}


window.addEventListener('scroll',()=>{
document.querySelectorAll('.feature-card').forEach(c=>{
c.style.transform='translateY(-3px)';
});
});