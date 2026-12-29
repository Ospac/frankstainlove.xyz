---
title: CSS
layout: web
---
<section markdown="1">
## CSS<sup>Cascading Style Sheets</sup>
`HTML`은 문서의 구조를 작성하는 문서, `CSS`는 각 요소들의 색상, 글꼴, 여백, 레이아웃, 애니메이션등을 설정하는 문서입니다

</section>
<section markdown="1">
## 선택자
![](../../assets/image/archive/homepage-workshop/css_selector.svg)
바꾸고 싶은 태그를 선택하고, 중괄호안에 적용할 속성들을 나열한다. 선택자가 없었다면 각 태그마다 일일이 스타일을 적용해야 했습니다

- 태그말고도 `class`와 `ID`를 선택할 수 있습니다
- 부모 태그 안에 특정 자식 태그를 선택할 수 있습니다
</section>
<section markdown="1">
## 기본 속성들

```
.container {
  width: 300px;
  height: 150px;
  max-width: 500px;
  min-width: 200px;

  color: red;
  background-color: rgb(255, 100, 30);
  opacity: 0.75;

  font-size: 18px;
  font-weight: bold;
  text-align: left;
  text-decoration: underline;
}
```
[더 많은 속성들](https://www.w3schools.com/cssref/index.php)
</section>

<section markdown="1">
## 박스모델<sup>box model</sup>
![https://developer.mozilla.org/en-US/docs/Web/CSS/Guides/Box_model](../../assets/image/archive/homepage-workshop/box_model.png)

- 기본적으로 `width`, `height`는 컨텐츠 자체의 크기만을 결정한다.
- `border`는 컨텐츠 경계에 선을 추가한다
- `padding`은 컨텐츠와 border 사이에 공간을 추가한다
- `margin`은 컨텐츠 바깥에 공간을 추가한다

이 `section`의 박스 모델 값
```
section {
	border: 1px solid blue;
	padding: 15px 35px;
	margin: 20px 30px 0 0;
}
```

</section>

<section markdown="1">
## display

- `block` : 줄을 모두 차지 e.g. `div`

- `inline` : 같은 줄에 나열되고 줄바꿈, 크기 지정 X (`span`, `a`)

- `inline-block` : 같은 줄에 나열되고 줄바꿈, 크기 지정 O 
    - (`button`, `input`)
- `flex`, `grid` : 더 정교한 요소 나열 방식(1차원, 2차원)


</section>




<section markdown="1" class="relative">
## position
`relative` : 현재 위치에서 자유롭게 이동

`absolute` : 문서 혹은 부모 태그를 기준으로 자유롭게 이동 (부모 태그에 position이 지정된 경우)

`fixed` : 화면에 고정 시키기

<span class="elephant">
  <span>나 끼였어!</span>
  <img src="../../assets//image/archive/homepage-workshop/elephant.png" width=150 height=100>
</span>
</section>

<section markdown="1">
## 반응형 디자인, 미디어 쿼리

- 웹 페이지가 다양한 기기에서 접속됨에 따라, CSS 작성도 복잡해질 수 있습니다. 흠 .. 휴대폰, 태블릿, PC... 애플워치?


- 그러나 꼭 모든 크기에 적합한 디자인을 갖춰야하는 것은 아닙니다. 작은 웹이니까요

CSS에서는 미디어 쿼리<sup>media query</sup>라는 기능을 통해 환경, 크기에 적합한 스타일을 적용할 수 있습니다

```
.media-query {
  width: 500px;
}

@media (max-width: 768px) {
  .media-query {
    width: 250px;
  }
  .elephant {
    bottom: 0;
  }
}
```
</section>
<div markdown="1" class="ascii">

```
    .----.   @   @ 건조하지않아?
   / .-"-.`.  \v/     
   | | '\ \ \_/ )
 ,-\ `-.' /.'  /
'---`----'----'

```
</div>