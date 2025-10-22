const params = new URLSearchParams(window.location.search);
const foo = params.get("foo");
console.log(foo); // prints the value of the 'foo' parameter in the URL
