"""Integration tests for a disposable local installation. Creates fictional records."""
import json
from urllib.request import Request, urlopen
from urllib.error import HTTPError

def api(app, status=200, **payload):
    url = 'http://127.0.0.1:8181/api.php?app=' + app
    req = Request(url, data=json.dumps(payload).encode() if payload else None,
                  headers={'Content-Type': 'application/json'})
    try:
        response = urlopen(req, timeout=12)
    except HTTPError as error:
        response = error
    with response:
        result = json.load(response)
        assert response.status == status, (response.status, result)
        return result

for title, asset, priority, notes in [
    ('Replace oil filter','Generator 02','Low',['Filter ready','Replaced and tested']),
    ('Check shaft alignment','Pump 04','High',['Inspection started']),
    ('Inspect coolant lines','Truck 17','Normal',[]),
    ('Replace bearing','Motor 08','High',[])
]:
    row = api('shift',action='create',title=title,asset=asset,priority=priority)[0]
    for index,note in enumerate(notes):
        cmd = {'action':'advance','id':row['id'],'from':row['status'],'title':note}
        row = api('shift',**cmd)[0]
        assert row['status'] == ['In progress','Closed'][index]
        assert row['history'][index]['note'] == note
        api('shift',409,**cmd)
    if len(notes)==2:
        api('shift',409,action='advance',id=row['id'],title='Retry',**{'from':'Closed'})
api('shift',422,action='advance',id='invalid',title='Invalid order')
print('Maintenance passed')
