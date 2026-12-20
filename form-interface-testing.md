# Peer form testing

## Steve
### Discoverability
* All forms are in a centered list with a description to let you know what you are about to do
* Hovering a link has a different visual state
### Storytelling
* Home link (to return) -> 
    - Smaller than the form and likely given less importance on purpose (smaller font-size, lighter border). Good!
* Title -> 
    - Stands out the most as it's centered and uses the largest font-size
* Short description -> 
    - Doesn't feel like it's part of the forms metadata (not grouped properly)
* Fields -> 
    - Visually doesn't feel like the most important part of the form
* Submit button -> 
    - Message varies on each form which is good. Some don't work as well such as "Push me" for Calculating Berries
* Output ->
    - Visually feels like part of the submit button
### Legibility, Pleasurability, Accessibility
* The gradient background makes it hard to differentiate elements
* Some descriptions are so small that they are barely legible, especially with white text (e.g. Login Form)
    - Descriptions should probably say 'text' instead of 'string'
* Label hints instead of placeholders for hints
    - "Talking points" label vs "What is your question?" placeholder
    - What is length and width referring to (Paint Calculator)
    - Some label descriptions are a little confusing like "rate of percentage". Should I be entering a % symbol?
    - (Tax Calculator) what kind of tax is being calculated, what states? what if I'm not from the US
* Buttons should use a pointer cursor
* I appreciate that there are some highlighted elements such as the 5 in "Hello" has 5 characters. The output messages themselves feel like they were given more thought than the visual look of it. 
    - Some information is unnecessarily repeated in output (Pizza party)
    - Properly formatted dollar amounts? $134.8 vs $134.80 (Tax Calculator)
* The select menu feels good to use (Tax Calculator)
* Previously entered inputs popup, nice
* Adequate input types are used
### Stability
* Hovering links moves the form
* Multiple text inputs
    - Lets you enter an empty name and empty "talking points"
* Paycheck calculator: functions properly
* Calculating berries: functions properly
* Drinking calculator
    - Does not recieve the current year properly, limits max year to 2022
    - Does not go further back than 1900, good
* Character counting
    - works properly, should empty strings be accepted?
* Login form
    - no error message if I fail log-in.
* Pizza party
    - breaks when # of pizzas = 0
* Paint calculator: functions properly
* Self-checkout: functions properly
* Simple interest: functions properly
* Compound interest
    - breaks if n = 0
* Tax Calculator
    - I'm not sure if this one really works of it's just rounding to the nearest int
### Mobile Experience
* Spacing at the top and bottom of viewport
* Lots of padding
* Don't have to scroll to see output
* Home link is too tiny!
* Can't screen read
### Possible Improvements
The forms need more spacing between elements to breathe. Spacing within elements would also help (inputs, buttons). The gradient background would be fine if the form and home link had it's own solid color background to give it it's own layer. Wording can be improved so that anyone would be able to understand what the form and its inputs are for. Test more edge cases
---

## Burooj
### Discoverability
* All forms are in a centered list with a description to let you know what you're about to do. 57 exercises doesn't make much sense without context because not all of them are done 
* Hovering a link has a different visual state
    - Plenty of padding with black on a red background, good. I like the Persona animation when hovering and numbered exercises.
### Storytelling
* No way to return to index -> 
* Title from index ->
    - Still doesn't make sense without context
* Lack of Title -> 
    - Where am I when I enter the form (in the case that someone lands on the page without being routed from the index)
* Lack of a description -> 
* Fields -> 
    - Visually doesn't feel like the most important part of the form
* Submit button -> 
    - Feels like the most important piece, bold witha a lot of padding
* Output ->
    - Distinct from other parts, good. 
### Legibility, Pleasurability, Accessibility
* Fields
    - I like that the placeholder transitions to the label
    - Kinda hard to see the placeholder though (contrast issue). Someone who doesn't have the best eye sight might only see the underline
    - The field expanding when focused is good but doesn't need the placeholder
    - Number incrementers feel too tiny on fields like Simple Math
    - Unique radio buttons. It's hard to see the full text when it's "selected", shaking is a little annoying but I see what you were going for
    - Should specify unit of measurement when asking for length and width
    - (Pizza party) How many people for what?
    - (Paint Calculator) Limits products to 3, Label and input layout messed up when on top of each other
    - (Currency) Don't know what the euros are being converted to 
    - (Tax Calc) Should specify state format
    - (Temp Calc) nice letting you choose your languages but doesn't seem like it was given much effort styling wise, resets language on submit
    - (BMI Calc) steps in slider are a little hard to control, "BMIBMI"?
    - (multistate calc) once again maryland doesn't exist :( Why is county required?
    - (Troubleshoot car issues) Not sure what's going on here. Broken
* Submit
    - glitches out sometimes, maybe this was intended? It's when you hover directly over the text
    - some descriptions don't make sense: "legalize"? 
* Output 
    - Very clear
    - Comes with highlighted text for the value entered
    - As Derek said, maybe output shouldn't always be at the bottom. For example MadLib, the form is so long that you might not see the output generated
    - Tombstone alignment
    - cool messages
### Stability
* Saying Hello
    - doesn't handle empty string
* Counting # of characters: functions properly, handles "        " properly, should spaces count? Not sure
* Printing quotes
    - doesn't handle empty strings
* MadLib
    - should probably specify tense and plurality of articles
* Simple Math
    - doesn't handle div by 0
* Retirement Calculator: functions properly
* Area of a Rect. Room
    - functions properly but placeholder remains when you type invalid inputs
* Pizza Party: functions properly
* Paint Calculator: functions properly
* Self Checkout: functions properly
* Currency Conversion: functions properly
* Computing Simple Interest: functions properly
* Determining Compound Interest: functions properly
* Tax Calculator
    - apparently Maryland doesn't exist, among many others
* Password Validation: may or may not function properly?
* Legal Driving Age: functions properly
* Blood Alcohol Calculator
    - I'm not sure if this is being calculated correctly
* Temp Converter: functions properly
* BMI Calculator: functions properly
* Multistate Sales Tax Calc
    - can't even use it
* Numbers to Names: functions properly
* Comparing Numbers
    - entered -1 for all numbers, largest is 51? Hardcoded values I think
* Troubleshooting Car Issues: broken
* Anagram Checker
    - doesn't factor empty string
### Mobile Experience
* need more padding between index list items
    - nice that the animation still plays once clicked
* have to scroll to get to submit button
* a little padding would help on the sides. inputs take up too much space
* can't screenread
### Possible Improvements
Visually, there are a lot of cool things going on but sometimes that takes priority over usability and functionality. Some forms are a little broken, not accounting for rare edgecases.
---

## Drew
### Discoverability
* Everything is on one page, nice!
### Storytelling
* tombstone layout, ruh roh
* Main Title -> 
    - Maybe this shouldn't be given as much emphasis
* Links -> 
    - Tells you: Here are the exercises for programmers, nice! 
* Form Title ->
    - Introduces the content
* Short description -> 
    - Doesn't feel like it's part of the forms metadata (not grouped properly). The spacing makes me think they are part of the labels
* Fields -> 
    - Visually separate
* Submit button -> 
    - Distinct, with clear messages
* Output ->
    - Visually separate (good), should the user have an idea of what will happen before they click submit?
### Legibility, Pleasurability, Accessibility
* (Paint Calculator) gradient is cool but why is it given this specific styling?
* (BAC Calc) wrong title
* Links -> 
    - Horizontally layed out, kinda works beause there are only 5 but what if you added more?
    - Numbering them makes me think that you skipped between some? Why?
* Form Title ->
    - Needs a heavier weight 
* Short description -> 
    - Doesn't feel like it's part of the forms metadata (not grouped properly). Nice messages though
* Fields -> 
    - Input font size is too small
    - Labels are too small
    - (SelfCheckout) limits # of items
    - Some inputs are too wide ex. numbers
* Submit button -> 
    - Type has little emphasis
* Output ->
    - tombstone
### Stability
* Pizza party: functions properly
* Paint calculator: functions properly
* Self-checkout: functions properly
* Password validation: not sure if it functions properly
* BAC Calculator: functions properly
* How come there is a slight delay between loading links, what's going on behind the scenes? Maybe it's just my device
### Mobile Experience
* In this case, I think the form links should go towards the bottom. Takes up too much space
* Inputmodes please!
* Clicking labels takes me to the input
* Can't screen read
### Possible Improvements
I like that everything feels concise. It has a basic feel to it which could be good if elements were given the right amount of emphasis. The messages give it some personality, making it feel less robotic. Limiting the number of exercises gave you time to cover edgecases properly (I think). Try to avoid the tombstone layout
---

## Craig
### Discoverability
* On the index page, elements extend outside the viewport (horizontally)
* Style matches the rest of the site
### Storytelling
* needs a link to index, or (with this many forms) needs a link to other forms within forms
* Form Title ->
    - Introduces the content
* Description ->
    - only on some forms, why?
* Fields -> 
    - Labels aren't connected (visually) to inputs 
    - Madlib is very long, needs a clear
* Submit button -> 
    - Distinct, with clear messages
* Clear button ->
    - only on certain forms, why?
* Output ->
    - comes directly after submit button
### Legibility, Pleasurability, Accessibility
* Fields -> 
    - Some feel too small when layed out vertically
* Submit button -> 
    - looks the same as other buttons (eg "Start Game")
* Output ->
    - errors aren't visually distinct
* tombstone, everything is equally spaced (no sense of grouping)
### Stability
- I'll list only 5 but if one of the others is buggy I'll list it.
* Guessing game:
    - if I switch the difficulty level while I'm in the middle of another game, the data isn't cleared and it looks like I started the new level
* Magic 8 Ball
    - doesn't handle empty string
* Retirement age
    - doesn't handle negative age, doesn't obtain years but displays the difference
* Simple math: functions properly
* Age Checker: functions properly

* (Login, Product Search) in this context, need the keys to check for accurate information
* (MadLib) doesn't handle empty string
* (Tax Calc) entered a fake state and input was processed
### Mobile Experience
* The index page is not scaled properly
* input field goes off screen
* some input fields are way too small (mad libs)
* input modes please
* Can't screen read, i'm starting to think this is a me problem
### Possible Improvements
Nice job on the backend but the layouts need some work. Everything feels spaced evenly and the tombstone layout doesn't help. Try putting input fields next to each other
---

## Andy
### Discoverability
* Not sure if it was intended but I kinda like the barebones styling
    - list items need more spacing though
    - also some padding on the body/section
### Storytelling
* needs a description
* Return link (thank you!) ->
* Form Title ->
    - Introduces the content properly
* Fields -> 
* Submit button -> 
    - Goes directly after (next to) input, reads clearly
* Output ->
    - Displayed before everything else, nice

* reads well. "You are doing X", do X, ask for response
### Legibility, Pleasurability, Accessibility
* Fields -> 
    - Labels should probably be shorter, 
    - (Saying Hello, Counting Characters) why limit message to 40 characters. Shouldn't messages be textareas? Can't tell how many characters I've inputted so far, have to manually do it
* Submit button -> 
    - feels a little tiny
* Output ->
    - visually, not distinct
### Stability
* I'll only list the ones that miss edgecases or have "bugs"
    - all function properly, nice!
* (#5 - #20) nothing here
### Mobile Experience
* Everything feels too tiny, is it not scaled properly?
* can barely see input fields on phones with default styling
### Possible Improvements
I think this one is still in the works (assuming this is Andy Polito) so I'm not going to judge harshly. Make sure to put in the viewport metadata to scale elements properly. Horizontal storytelling might work fine for shorter inputs but doesn't work as well for something like Mad Lib.




