---
title: html
layout: web
---


<section markdown="1">
## HTML<sup>Hypertext Markup Language</sup>

웹페이지의 뼈대/구조를 위한 컴퓨터 언어, **태그**들로 이루어진다.
![태그의 구조](../../assets/image/archive/homepage-workshop/tag.svg)
```html
<strong>
  만약 이끼가 꿈을 꾼다면, 나는 그들이 비를 꿈꿀 것이라 확신한다 
  (이끼와 함께)
</strong>
```
<strong>만약 이끼가 꿈을 꾼다면, 나는 그들이 비를 꿈꿀 것이라 확신한다 
(이끼와 함께)</strong>

<section>
</section>
</section>

<section markdown="1">
## 태그 목록
- **`<div>`** : 구역을 나누거나 레이아웃을 만들 때 사용
- **`<section>`** : 페이지 내에서 섹션을 나눌 때 사용
- **`<a>`** : 하이퍼링크를 만들 때 사용
- **`<img>`** : 이미지를 삽입할 때 사용
- **`<ul>`,** **`<ol>`**, **`<li>`** : 목록을 만들 때 사용
- **`<span>`** : 작은 구역을 나눌때 사용
- **`<input>`** : 사용자 입력을 받는 칸
- **`<button>`** : 클릭하는 버튼

<a href="https://developer.mozilla.org/ko/docs/Web/HTML/Reference/Elements">더 많은 태그 목록</a>
</section>
<section markdown="1">
## 시맨틱 태그
디자인에 직접적인 영향을 주지는 않지만, 으레 작성하는 태그들이 있다. 글을 쓸때 지키는 구조가 있는 것처럼 (제목, 문단, 인용, 페이지∙∙∙) HTML 문서에도 작성하는 구조가 있다. 스크린 리더에 큰 영향을 준다.
![html 시맨틱 태그 레이아웃](/assets/image/archive/homepage-workshop/html-sementics-layout.png)
</section>

<section markdown="1">
## a 태그 <sup>anchor tag</sup>
우리가 하이퍼링크라고 부르는 것, 문서와 문서를 연결함으로써 월드 와이드 웹을 가능하게 하는 태그다.
웹서핑은 푸른 링크들을 타고다니는 것이다. 원래 목적을 잊

- 하나의 글에 얼마나 많은 문서를 연결할 수 있을까? 
- [우리의 공간들이 원으로 연결된다면?](https://baccyflap.com/noai/)
- [하이퍼링크는 공간(다른 컴퓨터)를 넘어 다른 시간으로도 연결된다](https://web.archive.org/)
```html
<a href="www.frankstainlove.xyz">
  frankstainlove.xyz
</a>
```

<a href="mailto:ospac111@gmail.com">메일 보내기</a>
```html
<a href="mailto:ospac111@gmail.com">메일 보내기</a>
```

</section>

<section markdown="1">
## img
```
<img src="/assets/image/archive/homepage-workshop/img.webp" 
alt="우리에게 다른집은 없다, 1986, soviet poster" />
```
<img src="/assets/image/archive/homepage-workshop/img.webp" 
alt="우리에게 다른집은 없다, 1986, soviet poster" />

</section>

<section markdown="1">
## 부모-자식 태그
#### ul<sup>un-ordered list</sup>, ol<sup>ordered list</sup>
```html
<ul>
	<li></li>
	<li></li>
	<li></li>
</ul>
```
#### table
```html
<table>  
  <tr>  
    <th>작은웹</th>  
    <th>Contact</th>  
    <th>Country</th>  
  </tr>  
  <tr>  
    <td>Alfreds Futterkiste</td>  
    <td>Maria Anders</td>  
    <td>Germany</td>  
  </tr>  
  <tr>  
    <td>Centro comercial Moctezuma</td>  
    <td>Francisco Chang</td>  
    <td>Mexico</td>  
  </tr>  
</table>
```
<table>  
  <tr>  
    <th>Company</th>  
    <th>Contact</th>  
    <th>Country</th>  
  </tr>  
  <tr>  
    <td>Alfreds Futterkiste</td>  
    <td>Maria Anders</td>  
    <td>Germany</td>  
  </tr>  
  <tr>  
    <td>Centro comercial Moctezuma</td>  
    <td>Francisco Chang</td>  
    <td>Mexico</td>  
  </tr>  
</table>
</section>
<section markdown="1">

## `<head>`와 `<body>` 
`head` 태그에는 현재 문서의 설정, 메타데이터를 위한 태그가 들어간다.
- 
!doctype html
charset="UTF-8"
lang="ko"
</section>


<section markdown="1">
## 도둑질하기

다른 페이지의 HTML, CSS 코드는 언제나 볼 수 있고 가져올 수 있다.
다만 도둑질은 계속해봐야 알 수 있는 요령이 있다.

```
# 개발자 도구 단축키

mac : ⌘ + ⌥ + i, 
window : F12
```
</section>

<section markdown="1">
## 페이지 호스팅, CMS<sup>content management system</sup>
- [VSCode](https://code.visualstudio.com/download)
- [neocities](https://neocities.org/)
- [github](https://github.com/)
- [git](https://git-scm.com/install/windows)

- [lichen-markdown](https://github.com/Ospac/lichen-markdown-custom)
- [php](https://www.php.net/downloads.php?os=osx&osvariant=osx-homebrew&version=default)
</section>

<section markdown="1">
<h2>추가 자료</h2>

- [HTML이란 무엇인가](https://www.freecodecamp.org/korean/news/what-is-html-definition-and-meaning/)
- [생활코딩](https://opentutorials.org/course/3084)
</section>

<div markdown="1" class="ascii">

```
                       .-'~~~-.                 
                     .'o  oOOOo`.
                    :~~~-.oOo   o`.
                     `. \ ~-.  oOOo.
                       `.; / ~.  OO:
                       .'  ;-- `.o.'
                      ,'  ; ~~--'~
                      ;  ;
_______\|/__________\\;_\\//___\|/____________________\|/_______\|/____\|/________\|/_____\|/____________________\|/_____

```
</div>