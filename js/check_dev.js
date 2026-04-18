// ((function () {
//     var callbacks = [],
//         timeLimit = 50,
//         open = false;
//     setInterval(loop, 1);
//     return {
//         addListener: function (fn) {
//             callbacks.push(fn);
//         },
//         cancleListenr: function (fn) {
//             callbacks = callbacks.filter(function (v) {
//                 return v !== fn;
//             });
//         }
//     }

//     function loop() {
//         var startTime = new Date();
//         debugger;

//         if (new Date() - startTime > timeLimit) {
//             if (!open) {
//                 callbacks.forEach(function (fn) {
//                     fn.call(null);
//                 });
//             }
//             open = true;
//             window.stop();
//             alert('Bạn tắt chế độ developer để vào game đi không là mình sẽ cho bạn biết thế nào là tàn ác！');
//             document.body.innerHTML = "";
//         } else {
//             open = false;
//         }
//     }
// })()).addListener(function () {
//     window.location.reload();
// });

console.log("Cho phép bật chế độ Developer.");