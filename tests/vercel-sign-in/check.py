import http.cookiejar, json, os, pathlib, shutil, socket, subprocess, sys, tempfile, time, urllib.error, urllib.parse, urllib.request
repo=pathlib.Path.cwd()
paths=["api/index.php","models/dbconn.php","models/admin_access.php","controllers/index.php","controllers/ride_app_login.php","index.php","views/admin_workspace.php","views/admin_login.php"]
files={path:(repo/path).read_text() for path in paths}
files["db-after"]=files["models/dbconn.php"]
files["db-before"]=files["db-after"].replace("$databasePassword","$password")
files["fixture.php"]=(repo/"tests/vercel-sign-in/database-fixture.php").read_text()
files["fixture-router.php"]="<?php\nrequire __DIR__ . '/fixture.php';\nrequire __DIR__ . '/api/index.php';\n"
files["models/fixture-ca.pem"]="only a readability check for the database mock"
with tempfile.TemporaryDirectory() as folder:
    root=pathlib.Path(folder)
    for name,content in files.items():
        f=root/name
        f.parent.mkdir(parents=True,exist_ok=True)
        f.write_text(content)
    def exercise(baseline):
        launch={"DB_PASSWORD":"isolated-db-value","DB_SSL_CA":str(root/"models/fixture-ca.pem")}
        with socket.socket() as sock:
            sock.bind(("127.0.0.1",0))
            port=sock.getsockname()[1]
        php=subprocess.Popen(["php","-n","-d","display_errors=0","-d","log_errors=1","-d","session.save_path="+folder,"-S","127.0.0.1:"+str(port),"-t",folder,str(root/"fixture-router.php")],cwd=folder,env={"PATH":os.environ["PATH"],"LD_LIBRARY_PATH":os.environ.get("LD_LIBRARY_PATH",""),**launch},stdout=subprocess.DEVNULL,stderr=subprocess.PIPE,text=True)
        try:
            with_socket=False
            for unused in range(80):
                try:
                    with socket.create_connection(("127.0.0.1",port),timeout=.2): pass
                    with_socket=True
                    break
                except OSError: time.sleep(.05)
            assert with_socket, "PHP did not start"
            www=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
            def req(path, post=None, asjson=False):
                headers={"Accept":"application/json"}
                body=None
                if post is not None:
                    body=(json.dumps(post) if asjson else urllib.parse.urlencode(post)).encode()
                    headers["Content-Type"]="application/json" if asjson else "application/x-www-form-urlencoded"
                request=urllib.request.Request("http://127.0.0.1:"+str(port)+path,data=body,headers=headers)
                try: response=www.open(request,timeout=4)
                except urllib.error.HTTPError as e: response=e
                with response: return response.status,response.read().decode()
            endpoint="/controllers/index.php"
            def submit(pw):
                code,raw=req(endpoint,{"email":"valid-fixture","password":pw})
                return code,json.loads(raw)
            if baseline:
                code,d=submit("synthetic-form-value")
                assert code==503 and d["error"]=="unavailable",(code,d)
                print("Previous revision reproduced the sign-in failure with a valid fixture account.")
                return
            code,d=submit("")
            assert code==422 and d["error"]=="missing",(code,d)
            code,d=submit("wrong-fixture-value")
            assert code==401 and d["error"]=="invalid",(code,d)
            code,d=submit("synthetic-form-value")
            assert code==200 and d["success"] is True,(code,d)
            code,raw=req("/?workspace=status")
            assert code==200 and "dashboard" in json.loads(raw)["screens"],(code,raw[:100])
            code,raw=req("/")
            assert code==200 and '<title>Tricycle Franchise Management</title>' in raw,code
            for pw,expected in [("wrong-fixture-value",401),("synthetic-form-value",200)]:
                code,raw=req("/controllers/ride_app_login.php",{"username":"valid-fixture","password":pw},True)
                assert code==expected and json.loads(raw)["success"]==(expected==200),code
            print("Fixed revision: admin sign-in 200; authenticated workspace and dashboard shell 200; incorrect password 401; empty password 422; admin sign-in from the rider portal 200 and 401 as expected.")
        finally:
            php.terminate()
            php.wait()
    for name in ["models/dbconn.php","controllers/index.php","controllers/ride_app_login.php"]:
        subprocess.run(["php","-n","-l",str(root/name)],stderr=subprocess.STDOUT,stdout=subprocess.DEVNULL,check=True)
    shutil.copy(root/"db-before",root/"models/dbconn.php")
    exercise(True)
    shutil.copy(root/"db-after",root/"models/dbconn.php")
    exercise(False)
