import json, re
V='/Users/shazin/Documents/pickl-seo/uae/venues/'
def oct_fields(f):
    s=open(V+f).read()
    t=re.search(r'^- SEO title: (.+)$',s,re.M).group(1).strip()
    d=re.search(r'^- Meta description: (.+)$',s,re.M).group(1).strip()
    i=s.index('## Body v3 DRAFT'); fk=re.search(r'^- Focus keyword: (.+)$',s[i:],re.M).group(1)
    fk=re.sub(r'\s*\(.*$','',fk).strip()
    return t,d,','.join(x.strip() for x in fk.split(','))
S=lambda x:'<strong>'+x+'</strong>'
A=lambda href,txt:'<a href="'+href+'">'+txt+'</a>'
HEAT5='<ol class="v-heat"><li>plain</li><li>medium-ish</li><li>feel the heat</li><li>Nashville</li><li>the reaper<small>dine-in only, signed waiver</small></li></ol>'
HEAT4='<ol class="v-heat"><li>plain</li><li>medium-ish</li><li>feel the heat</li><li>Nashville</li></ol>'
TUB='<strong>Tub O\' House Pickles</strong>'
FIVE=f"{S('The Original')}, {S('The New Yorker')}, {S('The Jeff')}, {S('The BBQ Bacon Burger')} and {S('The Buffalo')}"
BEEF="Every beef burger is a grain-fed chuck patty, smashed on the grill and served on a potato bun."
BYO=f"{S('Build Your Own')}, single or double, or add a patty and make it a triple"
F_WRAP=('Can I have a burger or sando without the bun?','Yes. Any of our burgers, beef or plant-based, and any chicken sando can be made a lettuce wrap.')
F_REAPER=('Can I get the reaper delivered?','No. The reaper is dine-in only, and you sign a waiver first.')
def F_KIDS(v): return (f"Is there a kids' menu at {v}?",'Yes. Little Pickl meals come with a cheeseburger, chicken sando, chicken tenders or a plant-based burger, plus fries or carrot sticks and a drink.')
ALT={'DbAdgVojE9l':'Pickl cheeseburgers, chicken sando, fries and a milkshake on a table','DeloUOUl-rn':'Pickl fried chicken sando with lettuce, pickles and comeback sauce','DeL4ZYzjNh3':'Pickl Strawberry Oreo sundae','De_YR1nF2lt':'Pickl Messy Fries with beef bacon, pickles and secret sauce','DeygVErF9aS':'Pickl The Jeff cheeseburger with fried onions and ranch','DfjUifEDTNL':'Pickl spicy fried chicken sando','Df4x8dgl7Jg':'Pickl chicken sando held up','DeBlMlBDKFb':'Pickl Nashville hot chicken tenders','DcyZ3--Fpfo':'Pickl double cheeseburger with lettuce','DcqyPzaIMNh':'Pickl The New Yorker cheeseburger with tomato and lettuce','DdMJzCmAG2H':'Pickl chicken tenders with fries, pickles and dipping sauce','Dbptpk8GsD0':'Pickl double cheeseburger held up','Dfuer58lz6o':'Pickl chicken tender dipped in sauce','DcazIvYIEfv':'Pickl Spicy Dog and The Clown Dog','DdeLTT6l7ZJ':'Pickl Chicken Caesar Sando with parmesan','Ddyxoa9lytC':'Pickl double cheeseburger','DfOuJgZl9u3':'Pickl Nashville hot chicken sando','Dc-ojboD_kG':'Pickl triple smashed cheeseburger held up','DdHAPIekSR7':'Pickl BBQ bacon cheeseburger stack','Dd8boQil7yx':'Pickl spicy fried chicken sando with lettuce','DeYwYxPDOiE':'Pickl crispy chicken sando','Dd3R-bSFcJp':'Pickl double cheeseburger with lettuce and pickles','De6Oq9il8Ut':'Pickl double cheeseburger with lettuce','Da2wKN5FrmJ':'Pickl Nashville hot chicken tenders with fries and pickles'}
venues=[]
def add(slug,file,pid,check,hero_h,hero,addr,secs,gh,gb,faqs,thumb=None):
    t,d,fk=oct_fields(file)
    venues.append(dict(slug=slug,file=file,id=pid,check=check,hero_h=hero_h,hero=hero,address=addr,sections=secs,gh=gh,gb=gb,faqs=[dict(question=q,answer=a) for q,a in faqs],title=t,desc=d,focus=fk,thumb=thumb))

add('city-centre-mirdif','mirdif-city-centre.md',3637,'Mirdif','Pickl Mirdif City Centre',
 "Third lap of Mirdif City Centre. Bags getting heavy. Somebody says \"I'm starving\" again. Mirdif City Center restaurants? Pickl Mirdif is on Level 1, right beside the North Food Court, with award-winning smash burgers, and that's where the lap ends.",
 'Level 1, beside the North Food Court, City Centre Mirdif',
 [dict(heading="Pickl Mirdif feeds the group that can't agree.",image='ig:DbAdgVojE9l',items='SIG',body=f"Burger fans can go bespoke with {BYO}. Or they choose between our five signature burgers: {FIVE}. {BEEF}\n\nThe plant-based one gets The Original, The New Yorker, The Jeff or The Buffalo with a plant-based patty, so nobody's stuck with just fries."),
  dict(heading='Chicken fans, pick your heat.',image='ig:DeloUOUl-rn',body=f"Three sandos, all fresh chicken breast hand-breaded and fried to order: {S('The Chicken Sando')} with dill pickles, lettuce and comeback sauce, the {S('Chicken Caesar Sando')} with parmesan, and the {S('Buffalo Chicken Sando')} with buffalo sauce and ranch. {S('Tenders')} come three or six to an order, with dill pickles and a dipping sauce. Pick your heat for both:\n{HEAT5}"),
  dict(heading='Little meals for little legends.',image='',body="Little Pickl comes with a cheeseburger, chicken sando, chicken tenders or plant-based burger, plus fries or carrot sticks, and water, chocolate milk or apple juice. The smallest shoppers, sorted."),
  dict(heading="You've earned the sweet bit.",image='ig:DeL4ZYzjNh3',body=f"Shakes in vanilla, strawberry, chocolate or salted caramel, with Oreo or Lotus if you Make It Gooder. Sundaes in Lotus, Chocolate or Strawberry Oreo. And the {S('Famous Ice Cream Sando')}: your choice of ice cream in a deep-fried cinnamon sugar bun. Shopping counts as cardio. Probably.\n\nThe full line-up is on the {A('/ae/menu/','Pickl menu')}.")],
 'Up to Level 1, beside the North Food Court.',
 f"Open till midnight, and till 1am on Fridays and Saturdays, which makes it one of the late restaurants in Mirdif.\n\n{A('/ae/dubai/madinat-badr/','Pickl Madinat Badr')} is close by in Muhaisnah and goes till 2am. Map of the rest: {A('/ae/dubai/','the Dubai page')}.",
 [F_WRAP,('Can I try the reaper at Pickl Mirdif?',"Only if you're eating in, and only after you sign a waiver. It doesn't go out for delivery."),('Can I get Pickl Mirdif delivered?','Yes, via Talabat, Careem, Noon Food, Deliveroo or Keeta. For when the shopping bags win.')])

add('al-safa','al-safa.md',422,'Al Safa','Pickl Al Safa',
 "Award-winning smash burgers, pick-up and delivery only, right next to Jummah Masjid on Street 23B. No cross-city drive needed. Swing by and grab it, or stay home and let it come to you.",
 'Street 23B, next to Jummah Masjid, Al Safa',
 [dict(heading='Grab it, go.',image='ig:De_YR1nF2lt',body=f"No tables here, so it's all about getting good food into your hands fast. Cheeseburgers, chicken sandos, tenders, hot dogs and fries, cooked when you order and bagged up to travel.\n\n{S('Messy Fries')} pile beef bacon, dill pickles and secret sauce on top. {S('Fries')} and {S('Spicy Fries')} are there for purists and heat-seekers."),
  dict(heading='The Jeff burger, Jeffed up.',image='ig:DeygVErF9aS',items='SIG',body=f"{S('The Jeff')} has the most personality on the menu: double chuck patty, cheese, feel the heat spice, fried onions and ranch. {S('Jeff It Up')} spice is on the sides list. Putting one on the other is entirely possible. We're saying nothing.\n\nThe other four signatures are {S('The Original')}, {S('The New Yorker')}, {S('The BBQ Bacon Burger')} and {S('The Buffalo')}. Or go bespoke with {BYO}. {BEEF}"),
  dict(heading='Chicken sandos and tenders, to go.',image='ig:DfjUifEDTNL',body=f"Fresh chicken breast, hand-breaded and fried to order, for {S('The Chicken Sando')}, the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}, plus {S('tenders')} in threes or sixes. Pick your heat:\n{HEAT4}\nThe reaper is dine-in only, so it isn't served at Al Safa.")],
 'Look for the mosque on Street 23B.',
 f"Find Jummah Masjid and Pickl is right next door. Pull up, grab your bag, go.\n\n{A('/ae/dubai/city-walk/','Pickl City Walk')} isn't far if you'd rather sit down, and it's open 24 hours. The other Dubai Pickls live on {A('/ae/dubai/','the Dubai page')}.",
 [('Is there a plant-based burger at Pickl Al Safa?','Yes. The Original, The New Yorker, The Jeff and The Buffalo all come with a plant-based patty, and so does Build Your Own.'),F_KIDS('Pickl Al Safa'),F_WRAP,('Does Pickl Al Safa deliver?','It does, on Talabat, Careem, Noon Food, Deliveroo and Keeta. No circling Street 23B required.')],thumb=1540)

add('madinat-badr','madinat-badr.md',424,'Badr','Pickl Madinat Badr',
 "Looking at restaurants in Muhaisnah after midnight? Pickl Madinat Badr brings award-winning smash burgers and fresh fried chicken to Souq Badr, the neighbourhood's own little community mall, open 11am till 2am.",
 'Souq Badr, Building 2, Shop 9-10, Muhaisnah 1',
 [dict(heading='Pickl Madinat Badr, chicken first.',image='ig:Df4x8dgl7Jg',body=f"The burgers get the fame. The chicken deserves a hearing. Every sando starts as fresh chicken breast, breaded by hand and fried once you've ordered.\n<ul><li>{S('The Chicken Sando')}: dill pickles, lettuce and comeback sauce.</li><li>{S('Chicken Caesar Sando')}: Caesar sauce, parmesan and cheese.</li><li>{S('Buffalo Chicken Sando')}: buffalo sauce, ranch and parmesan.</li></ul>"),
  dict(heading='Plain to the reaper, medium-ish in between.',image='ig:DeBlMlBDKFb',body=f"Five heat levels for the sandos and the tenders:\n{HEAT5}\nNashville at midnight is a strong move. The reaper is dine-in only, and you sign a waiver before it reaches the table.\n\n{S('Chicken tenders')} come in threes or sixes, {S('Sando Fries')} put fresh fried chicken and comeback sauce on fries, and {S('The Legendary Chicken Melt')} is tenders, cheese and comeback sauce on a potato bun."),
  dict(heading='Burgers in Muhaisnah, also sorted.',image='ig:DcyZ3--Fpfo',items='SIG',body=f"Go bespoke with {BYO}. Or choose between our five signature burgers: {FIVE}. {BEEF}\n\nHot dogs, plant-based burgers and shakes round it off on the {A('/ae/menu/','menu page')}.")],
 'Find it in Souq Badr, Muhaisnah 1.',
 f"Building 2, Shop 9-10, Souq Badr, Muhaisnah 1.\n\nShopping first, food after: {A('/ae/dubai/city-centre-mirdif/','Pickl Mirdif City Centre')} is close, on Level 1. Every Dubai Pickl is on {A('/ae/dubai/','the Dubai page')}.",
 [F_REAPER,F_KIDS('Pickl Madinat Badr'),F_WRAP,('Does Pickl Madinat Badr deliver?','Yes, on Talabat, Careem, Noon Food, Deliveroo and Keeta.')])

add('corniche','corniche-wtc.md',1382,'World Trade','Pickl Corniche, World Trade Center Mall',
 "Pickl Corniche, Pickl WTC. Two names, one spot among the WTC restaurants: award-winning smash burgers on the ground floor of World Trade Center Mall, right in the middle of Abu Dhabi.",
 'Ground Floor, World Trade Center Mall, Abu Dhabi',
 [dict(heading='Pickl WTC. The downtown one.',image='',body="It's the only Abu Dhabi Pickl in the city centre. Khalifa City and Saadiyat are a drive away. This one is between the shops. After work, after shopping, halfway through the errands. All valid."),
  dict(heading='Opinions welcome.',image='ig:DcqyPzaIMNh',items='SIG',body=f"Go bespoke with {BYO}, with bacon if you like. Or choose between our five signature burgers: {FIVE}.\n\nCan't be bothered deciding: The Jeff. Add a shake of {S('Jeff It Up')} spice when you want more Jeff in your life. The New Yorker is the other safe bet. {BEEF}"),
  dict(heading='Chicken sandos and tenders.',image='ig:DdMJzCmAG2H',body=f"Fresh chicken breast, hand-breaded and fried to order. Three sandos: {S('The Chicken Sando')}, the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}. {S('Tenders')} come in threes or sixes, with dill pickles and a dipping sauce. Pick your heat:\n{HEAT5}"),
  dict(heading='What you see is what you get.',image=5778,body=f"No mystery, no fuss. The Original, The New Yorker, The Jeff, The Buffalo and Build Your Own all come with a plant-based patty for the vegetarians. And for anyone who thinks the pickle is the best bit (correct), there's a {TUB} in dill, onion or chilli. Made fresh daily, like every sauce and spice blend.\n\nThe {A('/ae/menu/','Pickl Corniche menu')} has the rest, from hot dogs to shakes and sundaes.")],
 'Ground floor. Ticketless car park.',
 f"Pickl is on the ground floor with the other WTC Mall restaurants, on Khalifa Bin Zayed The 1st Street, not in the food court. The mall car park bills through Salik, so you just drive out.\n\n{A('/ae/abu-dhabi/khalifa-city/','Pickl Khalifa City')} is open till 4am, and {A('/ae/abu-dhabi/mamsha-al-saadiyat/','Pickl Mamsha Al Saadiyat')} is at Soul Beach. Or see {A('/ae/abu-dhabi/','every Pickl in Abu Dhabi')}.",
 [('Can I get Pickl Corniche delivered?','Yes. On Talabat and Deliveroo it goes by Pickl WTC. It\'s on Careem, Noon Food and Keeta too.'),("What's a Legendary Melt?",'There are two. The Patty Melt: double chuck patties, cheese, white onion and secret sauce. The Chicken Melt: fried tenders, cheese and comeback sauce.'),F_WRAP,F_KIDS('Pickl Corniche'),F_REAPER])

add('khalifa-city','khalifa-city.md',3568,'Khalifa','Pickl Khalifa City',
 "3am in Abu Dhabi and most restaurants in Khalifa City have gone dark. Pickl Khalifa City hasn't: award-winning smash burgers at Gardens Plaza, 10am till 4am, every night of the week.",
 'Gardens Plaza, Khalifa City SW18',
 [dict(heading='Midnight calls for a cheeseburger.',image='ig:Dbptpk8GsD0',items='SIG',body=f"{S('The Original')} is the 1am order, {S('The Jeff')} if you want it with a kick. {S('The New Yorker')}, {S('The BBQ Bacon Burger')} and {S('The Buffalo')} make five, or go bespoke with {BYO}. The 3am burger gets exactly the treatment the lunchtime one does: a grain-fed chuck patty, smashed on the grill, on a potato bun.\n\nThe {S('Legendary Patty Melt')} and {S('Legendary Chicken Melt')} are there when you fancy a change."),
  dict(heading='Tenders for the table, or for one.',image='ig:Dfuer58lz6o',body=f"Chicken tenders come in sixes for the table, or threes when the table is just you. Fresh breast, hand-breaded and fried to order, with dill pickles and a dipping sauce. The same chicken goes into {S('The Chicken Sando')}, the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}. Pick your heat:\n{HEAT5}"),
  dict(heading='All-beef hot dogs, for when the night gets silly.',image='ig:DcazIvYIEfv',body=f"The {S('Chicago Dog')}, the {S('OG Dog')}, the {S('Spicy Dog')}, or {S('The Clown Dog')} if the night has gone a bit silly. Build Your Own if none of those will do.\n\n{S('Messy Fries')} come loaded with beef bacon, dill pickles and secret sauce. Sauces and pickles are made fresh that day, and the rest is on the {A('/ae/menu/','full menu')}.")],
 'Grab a seat at Gardens Plaza.',
 f"Gardens Plaza is on Ahmed Bin Abdulaziz Al Mubarak Street, Khalifa City, SW18. Park at the plaza, walk in, grab a seat.\n\nDaytime plans? {A('/ae/abu-dhabi/mamsha-al-saadiyat/','Pickl Mamsha Al Saadiyat')} is at Soul Beach, and {A('/ae/abu-dhabi/corniche/','Pickl Corniche')} is inside World Trade Center Mall. Every Abu Dhabi Pickl is on the {A('/ae/abu-dhabi/','Abu Dhabi page')}.",
 [('Can I get Pickl Khalifa City delivered?','Yes, through Talabat, Careem, Noon Food, Deliveroo or Keeta.'),('Does Pickl Khalifa City do kids\' meals?','Yes, Little Pickl. A main, fries or carrot sticks, and water, chocolate milk or apple juice. Little meals for little legends.'),F_WRAP,F_REAPER])

add('mamsha-al-saadiyat','mamsha-al-saadiyat.md',3569,'Mamsha','Pickl Mamsha Al Saadiyat',
 "Sea on one side, award-winning burgers on the other. Pickl Mamsha Al Saadiyat is on the promenade at Soul Beach, Saadiyat Island, open 11am till midnight, every day.",
 'Soul Beach, Mamsha Al Saadiyat, Saadiyat Island',
 [dict(heading='Pickl Mamsha Al Saadiyat. Sea view included.',image='',body="Of the restaurants in Saadiyat, this is the burgers-by-the-beach one. Swim first, eat second. Or eat first and wait the full thirty minutes your mum warned you about."),
  dict(heading='Salty from the sea? Good start.',image='ig:DdeLTT6l7ZJ',body=f"The {S('Chicken Caesar Sando')} is hand-breaded chicken breast, fried to order, with Caesar sauce, lettuce and parmesan. The {S('Rocket Parma Salad')} is for anyone being good today. {S('Tenders')} come in threes or sixes. Pick your heat for the sandos and tenders:\n{HEAT5}\nFor everyone else, {S('The BBQ Bacon Burger')} stacks two smashed grain-fed chuck patties on a potato bun, or go bespoke with Build Your Own. {S('Spicy Fries')} belong right next to it."),
  dict(heading='Shakes, made Gooder.',image=7301,body=f"Vanilla, strawberry, chocolate or salted caramel. Make It Gooder with Oreo or Lotus. And for when the sun has properly got to you, a {S('Coke Float')}. Everything else is on the {A('/ae/menu/','full menu')}.")],
 'On the promenade at Soul Beach.',
 f"Pickl is on the Mamsha Al Saadiyat promenade, at Soul Beach.\n\nAfter midnight, {A('/ae/abu-dhabi/khalifa-city/','Pickl Khalifa City')} is the one, open till 4am, and {A('/ae/abu-dhabi/corniche/','Pickl Corniche')} is in World Trade Center Mall downtown. All of them are on the {A('/ae/abu-dhabi/','Abu Dhabi page')}.",
 [('Can I get Pickl delivered on Saadiyat?','Yes. Pickl Mamsha is on Talabat, Careem, Noon Food, Deliveroo and Keeta. Sand not included.'),F_KIDS('Pickl Mamsha'),('Does Pickl Mamsha do hot dogs?','Yes, all beef. Chicago Dog, OG Dog, Spicy Dog, The Clown Dog or Build Your Own.'),F_WRAP])

add('al-ain','al-ain.md',3638,'Al Ain','Pickl Al Ain',
 "Plenty of restaurants in Al Ain. Only one with Pickl on the sign, so nobody has to argue about which branch is closer. Award-winning smash burgers on Plot 10 in Zakhir, open 11:30am till 2am, every day.",
 'Plot 10, Zakher Drive Thru Park, Zakhir',
 [dict(heading='The best burger in Al Ain? Start with The Original.',image=2848,items='SIG',body=f"Double chuck patty, cheese, dill pickles, white onion, mustard and ketchup on a potato bun. It's the one every other burger on the menu gets measured against. Then work through the rest of our signatures, {S('The New Yorker')}, {S('The Jeff')}, {S('The BBQ Bacon Burger')} and {S('The Buffalo')}, or go bespoke with {BYO}. Every beef burger is a grain-fed chuck patty, smashed on the grill."),
  dict(heading='Plain to the reaper. Choose wisely.',image='ig:DfOuJgZl9u3',body=f"{S('The Chicken Sando')} is hand-breaded chicken breast, fried to order, with dill pickles, lettuce and comeback sauce. {S('Tenders')} come in threes or sixes. Both come at whatever heat you can handle:\n{HEAT5}\nMedium-ish if it's your first go. The reaper is dine-in only, with a signed waiver. {S('Sando Fries')} on the side.\n\nThen a sundae: Lotus, Chocolate or Strawberry Oreo. Optional, technically. {A('/ae/menu/','See the full Pickl Al Ain menu')}.")],
 'Find it at Zakher Drive Thru Park.',
 f"Head for Zakher Drive Thru Park in Zakhir and look for Plot 10. Pickl opened here as a drive-thru in June 2023, the first Pickl in Al Ain.\n\nIn the capital for the day, there are {A('/ae/abu-dhabi/','more Pickls in the emirate')}, including {A('/ae/abu-dhabi/khalifa-city/','Pickl Khalifa City')}, open till 4am.",
 [('Does Pickl Al Ain deliver?','Yes. Find it on Talabat, Careem, Noon Food, Deliveroo or Keeta.'),('Is there a plant-based burger at Pickl Al Ain?','Yes. The Original, New Yorker, Jeff and Buffalo each have a plant-based version, and so does Build Your Own. Plant-Based Fries too.'),F_WRAP,F_KIDS('Pickl Al Ain'),('Does Pickl Al Ain do milkshakes?','Yes. Vanilla, strawberry, chocolate or salted caramel, made Gooder with Oreo or Lotus.')])

add('al-jada','aljada.md',3639,'Jada','Pickl Aljada',
 "Fridge empty at 2am? Pickl Aljada serves award-winning smash burgers on East Boulevard, the long dining street through the middle of Aljada in Muwaileh, Sharjah, till 4am every night.",
 'Units BL1-007 / BL1-008, Muwailih Commercial, East Boulevard, Aljada',
 [dict(heading='One of the Muwaileh restaurants. The smashed one.',image='ig:Dc-ojboD_kG',body="Grain-fed beef, smashed and stacked on a potato bun. Chicken sandos and tenders breaded by hand and fried the moment you order. All-beef hot dogs. Sauces and pickles made fresh every day.\n\nNot a café, strictly. The shakes put up a decent fight, though: vanilla, strawberry, chocolate or salted caramel. Make It Gooder with Oreo or Lotus."),
  dict(heading="4am is cheeseburger o'clock.",image='ig:DdHAPIekSR7',items='SIG',body=f"{S('The Original')} if you want it classic, {S('The Jeff')} if the night needs a kick, {S('The BBQ Bacon Burger')} if you're going all in. {S('The New Yorker')} and {S('The Buffalo')} complete the five, or go bespoke with {BYO}.\n\n{S('Messy Fries')} on the side, piled with beef bacon, dill pickles and secret sauce. Then the {S('Famous Ice Cream Sando')}: your choice of ice cream in a deep-fried cinnamon sugar bun. {A('/ae/menu/','See the full menu')}."),
  dict(heading='Chicken sandos and tenders, any heat.',image='ig:Dd8boQil7yx',body=f"Three sandos, all fresh chicken breast hand-breaded and fried to order: {S('The Chicken Sando')}, the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}. {S('Tenders')} come in threes or sixes. Pick your heat for both:\n{HEAT5}")],
 "No ticket. The camera's got your plate.",
 f"Units BL1-007 and BL1-008, Muwailih Commercial, East Boulevard. Street parking along the boulevard is run by Parkin and charged around the clock. Nothing to lose at the machine: a camera reads your number plate.\n\nCloser to the water, the first Sharjah Pickl sits on {A('/ae/sharjah/al-hirah-beach/','Al Heera Beach')}. Both are on the {A('/ae/sharjah/','Pickl Sharjah')} page.",
 [('Can I make my burger bigger?','Yes. Add a patty, add cheese, finish with a truffle spritz.'),('What are Sando Fries?','Fries topped with fresh fried chicken, dill pickles, comeback sauce and parsley. A sando, minus the bun.'),F_WRAP,F_REAPER,('Does Pickl Aljada deliver?','All five apps have it: Talabat, Careem, Noon Food, Deliveroo and Keeta. Handy at 3am.')])

add('al-hirah-beach','al-hirah-beach.md',3552,'Hirah','Pickl Al Heera Beach',
 "Al Heera Beach, or Al Hirah if you spell it the other way. Same sand. Pickl Aljada closes later, but this is where Pickl first landed in Sharjah, and of all the Heera Beach restaurants on the promenade, it's the one serving award-winning smash burgers and chicken fried to order.",
 'Al Hirah Beach, Cluster 3, Venue 2',
 [dict(heading='A public beach for a first Sharjah Pickl.',image='',body="Bold choice. No regrets. Cluster 3 has been home since around New Year 2023."),
  dict(heading='Heera Beach restaurants, crunchy edition.',image='ig:DeYwYxPDOiE',body=f"Beach days want crunch. {S('The Chicken Sando')} is fresh chicken breast, hand-breaded and fried when you order, with dill pickles, lettuce and comeback sauce. Dressed up, there's the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}. {S('Tenders')} come in threes or sixes. Pick your heat:\n{HEAT5}\nMedium-ish is a safe bet in the sun. The reaper is dine-in only, and you sign a waiver first.\n\nLighter: the {S('Rocket Parma Salad')}. Much less light: a {S('Coke Float')}."),
  dict(heading='Smashed cheeseburgers, all present and correct.',image='ig:Dd3R-bSFcJp',items='SIG',body=f"Choose between our five signature burgers: {FIVE}. Or go bespoke with {BYO}. {BEEF} There are plant-based versions for vegetarians too. {A('/ae/menu/','See the full menu')}.")],
 'Cluster 3, by the little marina.',
 f"Al Heera Beach, Cluster 3, Venue 2. The promenade has three clusters of cafés and restaurants, and Cluster 3 is the one beside the small marina. Parking at the beach. Seats inside and out.\n\nUp past 1am? {A('/ae/sharjah/al-jada/','Pickl Aljada')} runs till 4am. The {A('/ae/sharjah/','Pickl Sharjah')} page has the pair.",
 [('Can I get Pickl Al Heera Beach delivered?','Yes. Talabat, Careem, Noon Food, Deliveroo and Keeta all bring it. The beach stays put, sadly.'),('Anything sweet after the beach?','Three sundaes: Lotus, Chocolate and Strawberry Oreo. Or two scoops in vanilla, strawberry, chocolate or salted caramel.'),F_KIDS('Pickl Al Heera Beach'),F_WRAP])

add('lagoon-stop','lagoon-stop-rak.md',2072,'Lagoon','Pickl Lagoon Stop, Ras Al Khaimah',
 "One emirate, one Pickl. Pickl Lagoon Stop is Unit 10 at Lagoon Stop in Mina Al Arab, open 10:30am till 1am, every day. Scrolling Ras Al Khaimah restaurants for the best burger in town? Start with the one Time Out Dubai named Best Burger, twice.",
 'Unit 10, Lagoon Stop, Mina Al Arab',
 [dict(heading='Pickl Lagoon Stop. Drive-thru, or stay a while.',image='',body="Among the Mina Al Arab restaurants, Pickl is the one at Lagoon Stop: order through the window and keep the engine running, or take an outdoor seat and stay a while."),
  dict(heading='The best burger in Ras Al Khaimah, same recipe as every other emirate.',image='ig:De6Oq9il8Ut',items='SIG',body=f"Grain-fed chuck patties, smashed on the grill, on a potato bun. Chicken breast breaded by hand and fried to order. Every sauce and pickle made fresh each day. That's our case.\n\nFirst burger here: {S('The Jeff')} or {S('The New Yorker')}, then work through {S('The Original')}, {S('The BBQ Bacon Burger')} and {S('The Buffalo')}. Fussy eaters go bespoke with {BYO}."),
  dict(heading='Chicken sandos and tenders, at the window.',image='ig:Da2wKN5FrmJ',body=f"{S('Tenders')} come in threes or sixes, fresh fried, with dill pickles and a dipping sauce. The same hand-breaded chicken goes into {S('The Chicken Sando')}, the {S('Chicken Caesar Sando')} and the {S('Buffalo Chicken Sando')}. Pick your heat:\n{HEAT5}\nThe reaper is dine-in only, so order it at a table, not the window, and sign the waiver first.\n\nHot dogs are all beef: the Chicago Dog, the OG Dog, the Spicy Dog and The Clown Dog. {A('/ae/menu/','See the full menu')}.")],
 'Sharjah is the next Pickl south.',
 f"Pickl is Unit 10 at Lagoon Stop, Mina Al Arab.\n\nDown the coast, Sharjah has two, at {A('/ae/sharjah/','Aljada and Al Heera Beach')}. After that, it's {A('/ae/dubai/','Dubai')}.",
 [('Does Pickl deliver in Ras Al Khaimah?','Yes. Talabat, Careem, Noon Food, Deliveroo and Keeta all cover Lagoon Stop. Skip the drive.'),('Which fries should I get?','Fries, Spicy Fries, Messy Fries, Sando Fries or Plant-Based Fries. Messy is the one you\'ll want napkins for.'),F_KIDS('Pickl Lagoon Stop'),F_WRAP])

json.dump(dict(venues=venues,alt=ALT),open('spec.json','w'),ensure_ascii=False,indent=1)
# checks
allt=json.dumps(venues,ensure_ascii=False)
print('dashes:',len(re.findall('[–—]',allt)))
for v in venues:
    txt=' '.join([v['hero']]+[s['heading']+' '+s['body'] for s in v['sections']]+[v['gh'],v['gb']])
    txt=re.sub('<[^>]+>',' ',txt)
    q=len(re.findall(r'\?\s',txt+' '))
    print(f"{v['slug']:20} id={v['id']} secs={len(v['sections'])} faqs={len(v['faqs'])} X?={q} title={v['title']}")
