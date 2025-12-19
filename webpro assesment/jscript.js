// document.writeln("This is an external file");

// var test = 4;

// document.writeln(test=="4");
// document.writeln(test==="4");

// let temp= 90;


// if(temp>=100){
//     document.writeln("Boiling");
// }else if(temp<100 && temp>=70){
//     document.writeln("Hot")
// }else{
//     document.writeln("cold")
// }

// let day=3;
// let fname="Ahmed"

// switch(day){
//     case 1:
//         document.writeln("Sunday");
//         break;
//     case 2:
//         document.writeln("Monday");
//         break;
//     case 3:
//         document.writeln("Tuesday");
//         break;
//     default:
//         document.writeln("error")
// }


// t=140;
// if(t >=100){
//     st="boiling";
// }else{
//     st = "not boiling";
// }

// let st= (t>= 100)?"boiling":"not boiling";

// for(let c =0; c<5; c++){
//     document.writeln(c);
// }

// var s=3;
// while(s<5){
//     document.writeln(s);
//     s++
// }


var person = {
    name:"Ahmed",
    major:"Cyber",
    hello:function(){
        console.log("welcome " + this.name)
    }

}
person.hello()

console.log(person.major)
person.name = "James"
console.log(person)
person.age = 22
console.log(person)
delete person.major
console.log(person)
console.log(Object.keys(person))
console.log(Object.values(person))
console.log(Object.entries(person))

var p2 = {}
Object.assign(p2,person,{major:"CS"})
console.log(p2)


for(var k in p2){
    console.log(k + p2[k])
}

function Person(name,major,age){
    this.name = name
    this.major = major
    this.age = age
}

var p3 = new Person("Moe", "IT", "20")

function Animal(name){
    this.name = name
}

Animal.prototype.sound = function(){
    console.log(this.name+ " sound")
}

let a = new Animal("elephant")
a.sound()

function Cat(name){
    this.name = name
}

Cat.prototype = Object.create(Animal.prototype)
let c = new Cat("cat")
c.sound()

class Animall{
    constructor(name){
        this.name = name
    }

    sound(){
        console.log(this.name+ " sound")
    }
}

var a2 = new Animall("dog")

a2.sound()

class Catt extends Animall{
    constructor(name,breed){
         super(name)
        this.breed = breed
    }
}

var a2 = new Animall("dog")
a2.sound()

var c2 = new Catt("kitten", "breed")
c2.sound()

let str = JSON.stringify(p2)
console.log(str)

let obj = JSON.parse(str)
console.log(obj)



