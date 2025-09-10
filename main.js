window.addEventListener('scroll',()=>{
    document.querySelector('nav').classList.toggle
    ('window-scroll',window.scrollY>0)
})


const faqs=document.querySelectorAll('.faq');
faqs.forEach(faq =>{
    faq.addEventListener('click',()=>{
        faq.classList.toggle('open');


        const icon=faq.querySelector('.faq__icon i');
        if(icon.className==='bx bx-plus'){
            icon.className='bx bx-minus'
        }else{
            icon.className='bx bx-plus'
        }
    })
} 
    
)



function search(){
    let filter=document.getElementById('find').value.toUpperCase();
    let item=document.querySelectorAll('.course');
    let l=document.getElementsByTagName('h4');
    for(var i=0;i<=l.length;i++){
        let a=item[i].getElementsByTagName('h4')[0];
        let value=a.innerHTML || a.innerText ||a.textContent;

        if(value.toUpperCase().indexOf(filter)> -1){
            item[i].style.display="";
        }
        else{
            item[i].style.display="none"; 
        }
    }
}



var videoPlayer=document.getElementById("videoPlayer");
var myVideo=document.getElementById("myVideo");

function stopVideo(){
    videoPlayer.style.display="none";

}
function playVideo(file){
    myVideo.src=file;
    videoPlayer.style.display="block";

}